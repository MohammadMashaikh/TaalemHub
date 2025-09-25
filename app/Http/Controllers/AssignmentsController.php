<?php

namespace App\Http\Controllers;

use App\Mail\AssignmentGradeMail;
use App\Mail\SubmitWorkMail;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AssignmentsController extends Controller
{
    

   public function list(Request $request)
    {
        $search = $request->search;

        $query = Assignment::with('course.instructor');

        $user = auth()->user();

        if ($user->hasRole('admin')) {
            // Admin -> see all
        } elseif ($user->hasRole('instructor')) {
            $query->whereHas('course.instructor', function ($queryIns) use ($user) {
                $queryIns->where('users.id', $user->id);
            });
        } elseif ($user->hasRole('student')) {
            $query->whereHas('course.students', function ($queryStu) use ($user) {
                $queryStu->where('users.id', $user->id);
            });
        }

        $query->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                ->orWhereHas('course', function ($q1) use ($search) {
                    $q1->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('course.instructor', function ($q2) use ($search) {
                    $q2->where('full_name', 'like', '%' . $search . '%');
                });
            });
        });

        $assignments = $query->paginate(10);

        return view('assignments.index', compact('assignments'));
    }






    public function show($id)
    {
        $assignment = Assignment::with(['course.instructor', 'media'])->findOrFail($id);
        $files = $assignment->getMedia('assignment-attachment');

        $submission = null;
        $submissionFiles = [];
        $comments = [];
        $allSubmissions = collect();

        if (auth()->check()) {
            if (auth()->user()->hasRole('student')) {
                $submission = $assignment->submissions()
                    ->where('user_id', auth()->id())
                    ->with('media')
                    ->first();

                if ($submission) {
                    $submissionFiles = $submission->getMedia('submission-files');
                }
            }

            if (auth()->user()->hasRole('instructor')) {
                $allSubmissions = $assignment->submissions()
                    ->with(['user', 'media'])
                    ->get();
            }
        }

        return view('assignments.show', compact('assignment', 'files', 'submission', 'submissionFiles', 'comments', 'allSubmissions'));
    }





    public function create()
    {
        $user = auth()->user();
        
        if ($user->hasRole('instructor')) {

            $courses = Course::where('instructor_id', $user->id)->get();

        } elseif ($user->hasRole('super-admin')) {
            
            $courses = Course::all('id', 'title');
        }

        return view('assignments.create', compact('courses'));
    }



    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'due_date' =>  'required|date',
            'course_id' => 'required|exists:courses,id',
            'points' => 'required|numeric',
            'attachments.*' => 'nullable',
            'attachments.name' => 'nullable|string',
            'attachments.file' => 'nullable|file|max:4096'
        ]);
        
        $data = collect($validatedData)->except('attachments')->toArray();

        $assignment = Assignment::create($data);
        
        if ($request->has('attachments')) {
            foreach ($request->attachments as $attach) {
                if (isset($attach['file']) && $attach['file']->isValid()) {
                    $mediaAdder = $assignment->addMedia($attach['file']);

                    if (!empty($attach['name'])) {
                        $mediaAdder->usingName($attach['name']);
                    }

                    $mediaAdder->toMediaCollection('assignment-attachment');
                }
            }
        }


        return redirect()->route('assignment.list')->with('success', 'Assignment Created Successfully');
    }




    public function edit(Assignment $assignment)
    {
        return view('assignments.edit', ['assignment' => $assignment]);
    }



    public function update($id, Request $request)
    {
         $validatedData = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' =>  'required|date',
            'points' => 'nullable|numeric',
            'attachments.*' => 'nullable',
            'attachments.name' => 'nullable|string',
            'attachments.file' => 'nullable|file|max:4096'
        ]);

        $assignment = Assignment::findOrFail($id);
        
        $data = collect($validatedData)->except('attachments')->toArray();

        $assignment->update($data);

        if ($request->has('attachments')) {
            foreach ($request->attachments as $attach) {
                if (isset($attach['file']) && $attach['file']->isValid()) {
                    $mediaAdder = $assignment->addMedia($attach['file']);

                    if (!empty($attach['name'])) {
                        $mediaAdder->usingName($attach['name']);
                    }

                    $mediaAdder->toMediaCollection('assignment-attachment');
                }
            }
        }

        return redirect()->route('assignment.show', $id)->with('success', 'Assignment Updated Successfully');

    }




    public function submit(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $validated = $request->validate([
            'comment' => 'nullable|string',
            'files.*' => 'required|file|max:4096',
        ]);

        $submission = Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => auth()->id(),
            ],
            [
                'comment' => $validated['comment'] ?? null,
                'status' => 'submitted',
            ]
        );

       
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $submission->addMedia($file)->toMediaCollection('submission-files');
            }
        }

         Mail::to(auth()->user()->email)->queue(new SubmitWorkMail($assignment, $submission));

        return redirect()->route('assignment.show', $assignment->id)->with('success', 'Your work has been submitted!');
    }




    public function grade(Request $request, $assignmentId, $submissionId)
    {
        $submission = Submission::where('assignment_id', $assignmentId)->findOrFail($submissionId);

        $validated = $request->validate([
            'score' => 'required|integer|min:0',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'status' => 'graded',
        ]);

        Mail::to($submission->user->email)->queue(new AssignmentGradeMail($submission->assignment, $submission));

        return back()->with('success', 'Submission graded successfully');
    }





    public function download(Media $media)
    {
        $user = auth()->user();

        // Case 1: File belongs to an Assignment (instructor resource)
        if ($media->model_type === Assignment::class) {
            $assignment = Assignment::findOrFail($media->model_id);

            // ✅ Students & instructors in this course can download
            if ($user->hasRole('instructor') || $user->id === optional($assignment->course)->instructor_id || $user->hasRole('student')) {
                return response()->download($media->getPath(), $media->file_name);
            }
        }

        // Case 2: File belongs to a Submission (student upload)
        if ($media->model_type === Submission::class) {
            $submission = Submission::findOrFail($media->model_id);

            // ✅ Allow owner of submission or instructor of course
            if ($submission->user_id === $user->id || $user->hasRole('instructor')) {
                return response()->download($media->getPath(), $media->file_name);
            }
        }

        abort(403, 'Unauthorized download');
    }



    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return back()->with('success', 'Assignment Deleted successfully');

    }


}
