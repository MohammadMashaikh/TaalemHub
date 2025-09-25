<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class InstructorController extends Controller
{
    

    public function index()
    {
        $instructors = User::whereHas('roles', function ($q) {
            $q->where('name', 'instructor');
        })->paginate(10);

        return view('instructors.index', compact('instructors'));
    }



    public function create()
    {
        $categories = Category::all();
        return view('instructors.create', compact('categories'));
    }



   public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'gender' => 'required|string',
            'phone' => 'required|string',
            'status' => 'required|in:Active,InActive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = collect($validatedData)
        ->except('image')
        ->merge([
            'full_name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
            'password' => Hash::make($validatedData['password']),
        ])
        ->toArray();
        
        DB::transaction(function () use ($request, $data){
            $user = User::create($data);

            if ($request->hasFile('image')) {
                $user->addMedia($request->file('image'))->toMediaCollection('instructor-image');
            }

            $user->assignRole('instructor');
        });

        return redirect()->route('instructor.list')->with('success', 'Instructor Created Successfully');
    }



    public function show($id)
    {
        $instructor = User::with('coursesTaught')->findOrFail($id);
        return view('instructors.show', compact('instructor'));
    }



    public function edit()
    {
        $instructor = auth()->user();
        // Get courses created by the instructor, with student count
        $courses = $instructor->coursesTaught()->withCount('students')->get();

        return view('instructors.edit-profile', compact('instructor', 'courses'));
    }
    


    public function delete($id)
    {
        $instructor = User::findOrFail($id);
        $instructor->delete();

        return redirect()->route('instructor.list')->with('success', 'Instructor Deleted Successfully');
    }

}
