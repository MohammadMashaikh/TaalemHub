<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ---------- Common / Super Admin stats ----------
        $mostStudentsInCourse = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();

        $total_courses     = Course::count();
        $total_income      = Course::whereHas('students')->sum('price');
        $total_instructors = User::role('instructor')->count();
        $total_students    = User::role('student')->count();

        $user = Auth::user();

        // Defaults (avoid undefined variables in Blade)
        $my_courses         = 0;
        $students_enrolled  = 0;
        $recent_submissions = collect();
        $enrolled_courses   = 0;
        $pending_assignments = 0;
        $deadlines          = collect();

        // ---------- Instructor specific data ----------
        if ($user && $user->hasRole('instructor')) {
            // Courses taught
            $my_courses = $user->coursesTaught()->count();

            // Total students across instructor’s courses
            $students_enrolled = $user->coursesTaught()
                ->withCount('students')
                ->get()
                ->sum('students_count');

            // Recent submissions for assignments in instructor’s courses
            $recent_submissions = Submission::with(['user', 'assignment.course'])
                ->whereHas('assignment.course', function ($q) use ($user) {
                    $q->where('courses.instructor_id', $user->id);
                })
                ->latest()
                ->take(8)
                ->get();
        }

        // ---------- Student specific data ----------
        if ($user && $user->hasRole('student')) {
            // Courses the student is enrolled in
            $enrolled_courses = $user->enrolledCourses()->count();

            // Assignments belonging to student's courses
            $assignmentsQuery = Assignment::whereHas('course.students', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });

            // Upcoming deadlines
            $deadlines = (clone $assignmentsQuery)
                ->where('due_date', '>=', Carbon::now())
                ->orderBy('due_date')
                ->take(10)
                ->get();

            // Pending assignments = no submission from this student
            $pending_assignments = (clone $assignmentsQuery)
                ->whereDoesntHave('submissions', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->count();
        }



            $income_data = [];

            for ($m = 1; $m <= 12; $m++) {
                $income_data[] = Course::whereHas('students')
                    ->whereMonth('created_at', $m)
                    ->get()
                    ->sum(function ($course) {
                        return $course->students()->count() * $course->price;
                    });
            }




        return view('dashboard', compact(
            'mostStudentsInCourse',
            'total_courses',
            'total_income',
            'total_instructors',
            'total_students',
            // Instructor
            'my_courses',
            'students_enrolled',
            'recent_submissions',
            // Student
            'enrolled_courses',
            'pending_assignments',
            'deadlines',
            'income_data'
        ));
    }
}
