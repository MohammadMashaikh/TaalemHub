<?php

use App\Http\Controllers\AssignmentsController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialAuthController;
use App\Livewire\Chat;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('auth/login');
});

// Google Socialite Login
Route::get('auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);

Route::get('auth/github', [SocialAuthController::class, 'redirectToGithub'])->name('auth.github');
Route::get('auth/github/callback', [SocialAuthController::class, 'handleGithubCallback']);


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::controller(UsersController::class)->prefix('users')->name('users.')->group(function () {
        Route::get('/list', 'index')->name('list');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
    });

    Route::controller(InstructorController::class)->prefix('instructor')->name('instructor.')->group(function (){
        Route::get('/list', 'index')->name('list');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit-profile', 'edit')->name('edit-profile');
        Route::get('/show', 'show')->name('show');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });


    Route::controller(CoursesController::class)->prefix('courses')->name('course.')->group(function () {
        Route::get('/list', 'index')->name('list');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{course}', 'show')->name('show');
        Route::get('/categories/instructors/{id}', 'getInstructorsByCategory')->name('getInstructorsByCategory');
        Route::post('/enroll/{course}', 'enrollCourse')->name('enroll');
        Route::get('/my-learning', 'myLearning')->name('my-learning');
    });


    Route::controller(AssignmentsController::class)->prefix('assignments')->name('assignment.')->group(function () {
        Route::get('/list', 'list')->name('list');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{assignment}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::post('/submit/{id}', 'submit')->name('submit');
        Route::delete('/destroy/{id}', 'destroy')->name('destroy');
        Route::post('/grade/{assignmentId}/{submissionsId}', 'grade')->name('grade');
        Route::get('/media/download/{media}', 'download')->name('media.download');

    });


    Route::controller(RoleController::class)->prefix('roles')->name('role.')->group(function () {
        Route::get('/list', 'list')->name('list');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('edit/{role}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
    });


    // Route::get('/chat/{user}', [MessageController::class, 'index'])->name('messages.chat');
    // Route::post('/chat/{user}', [MessageController::class, 'store'])->name('messages.store');
    // Route::get('/messages/all', [MessageController::class, 'allMessages'])->name('messages.all');



    Route::get('chat/{id?}', Chat::class)->name('chat');
    Route::get('/chat/{id?}', function ($id = null) {
    return view('pages.chat', ['id' => $id]);
    })->name('chat');


    Route::controller(ReportController::class)->prefix('report')->name('report.')->group(function () {
        Route::post('/courses', 'pdfCourses')->name('courses');
        Route::post('/instructors', 'pdfInstructors')->name('instructors');
        Route::post('/assignments', 'pdfAssignments')->name('assignments');
    });

});





require __DIR__.'/auth.php';
