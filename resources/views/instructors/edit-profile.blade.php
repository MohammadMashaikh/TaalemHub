@extends('layouts.master')

@section('content')
<div class="container py-5">
    <div class="card mb-4 shadow">
        <div class="card-body d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($instructor->name) }}" class="rounded-circle me-4" width="80" height="80" alt="Instructor Avatar">
            <div>
                <h4 class="mb-1">{{ $instructor->name }}</h4>
                <p class="text-muted mb-0">{{ $instructor->email }}</p>
                <small class="text-primary">Instructor Profile</small>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Courses Created</h5>
        </div>
        <ul class="list-group list-group-flush">
            @forelse ($courses as $course)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $course->title }}</strong><br>
                        <small class="text-muted">{{ Str::limit($course->description, 100) }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success">{{ $course->students_count }} Students</span>
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary btn-sm">Manage</a>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-muted">No courses created yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
