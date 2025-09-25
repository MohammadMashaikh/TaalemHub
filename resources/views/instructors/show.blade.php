@extends('layouts.master')

@section('content')
<div class="container py-5">
    <div class="card mb-4 shadow-sm">
        <div class="card-body text-center">
            <img src="{{ $instructor->getFirstMediaUrl('avatars') ?: asset('default-avatar.png') }}" class="rounded-circle mb-3" width="120" height="120" alt="Instructor Image">
            <h3 class="card-title">{{ $instructor->name }}</h3>
            <p class="text-muted mb-1">{{ $instructor->email }}</p>
            <p class="text-muted">{{ $instructor->category->name ?? 'Uncategorized' }}</p>
        </div>
    </div>

    <h4 class="mt-5 mb-3">Courses by {{ $instructor->name }}</h4>

    <div class="row">
        @forelse ($instructor->coursesTaught as $course)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $course->getFirstMediaUrl('cover') ?: asset('default-course.jpg') }}" class="card-img-top" alt="Course Image">
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="card-text text-muted">
                            Category: {{ $course->category->name ?? 'N/A' }}<br>
                            Students: {{ $course->students()->count() }}<br>
                            Duration: {{ $course->start_date?->format('M d, Y') }} - {{ $course->end_date?->format('M d, Y') }}
                        </p>
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary btn-sm">View Course</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No courses assigned to this instructor yet.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
