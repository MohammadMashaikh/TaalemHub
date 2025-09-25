<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatusEnums;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoursesController extends Controller
{
    
    // Now this below handled by livewire

    public function index(Request $request)
    {
        $search = $request->search;
        $courses = Course::withCount('students')
        ->when($search, function ($query) use ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        })
        ->paginate(12);

        return view('courses.index', compact('courses'));
    }


    public function create()
    {
        $categories = Category::pluck('name', 'id');
        $openStatus = CourseStatusEnums::OPEN;
        return view('courses.create', compact('categories', 'openStatus'));
    } 


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'instructor_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'price' => 'required|numeric',
            'status' => 'required|in:Open,Pause,Completed',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = collect($validatedData)->except('image')->toArray();

        DB::transaction(function () use ($request, $data) {

        $course = Course::create($data);

        if ($request->has('image')){
            $course->addMedia($request->file('image'))->toMediaCollection('course-image');
        }

    });

        return redirect()->route('course.list')->with('success', $request->title  . ' Course Created Successfully');

    }



    public function show(Course $course)
    {
        $course->load(['assignments', 'students'])->loadCount(['students', 'assignments']);

        return view('courses.show', compact('course'));
    }


   public function getInstructorsByCategory($id)
    {
        $instructors = User::role('instructor')
            ->where('category_id', $id)
            ->get(['id', 'full_name']);

        return response()->json($instructors);
    }



    public function enrollCourse(Course $course)
    {
        $student_id = auth()->id();

        // Check if already enrolled (optional but recommended)
        if (!$course->students()->where('student_id', $student_id)->exists()) {
            $course->students()->attach($student_id);
        } else {
            return redirect()->back()->with('error', 'You have already enrolled in this course.');
        }

        // Redirect back with success message or as you prefer
        return redirect()->back()->with('success', 'You have enrolled successfully.');
    }



    public function myLearning()
    {
        $user = auth()->user();

        if ($user->hasRole('student')) {

            $courses = Course::withCount('students')->whereHas('students', function ($query) use ($user) {
                    $query->where('student_id', $user->id);
                })->paginate(10);

        } elseif ($user->hasRole('instructor')) {
            
            $courses = Course::withCount('students')->with('instructor')->where('instructor_id', $user->id)->paginate(10);

        } elseif ($user->hasRole('super-admin')) {
            
            $courses = Course::withCount('students')->with('instructor')->paginate(10);

        } else {
           
            $courses = collect(); 
        }

        return view('courses.my-learning', compact('courses'));
    }



}
