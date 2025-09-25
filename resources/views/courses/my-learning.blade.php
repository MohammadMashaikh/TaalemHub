@extends('layouts.master')

@section('content')

<section class="table-components mt-5">
    <div class="container-fluid">

      <section class="card-components">
        <div class="container-fluid">
          <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>My Courses</h2>
                </div>
              </div>
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item active" aria-current="page">
                       My Courses
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="cards-styles">
            <div class="row">
              @forelse ($courses as $course)
                @php
                  $image = $course->getFirstMediaUrl('course-image'); 
                  $instructor_image = $course->instructor->getFirstMediaUrl('instructor-image');
                @endphp
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 mb-5">
                  <div class="card-style-1 p-4 rounded shadow-sm bg-white h-100 d-flex flex-column">
                    <div class="card-meta d-flex align-items-center mb-3">
                      <div class="image me-3">
                        <img class="rounded-circle" src="{{ $instructor_image }}" alt="" style="width:40px; height:40px; object-fit:cover;" />
                      </div>
                      <div class="text">
                        <p class="text-sm text-medium mb-0">
                          Instructor: <a href="{{ route('course.show', $course->id) }}">{{ $course->instructor->full_name }}</a>
                        </p>
                      </div>
                    </div>

                    <div class="card-image mb-3" style="height: 160px; overflow: hidden; border-radius: 0.375rem;">
                      <a href="{{ route('course.show', $course->id) }}">
                        <img class="w-100 h-100" src="{{ $image }}" alt="" style="object-fit: cover;" />
                      </a>
                    </div>

                    <div class="card-content mt-auto">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h4 class="h5 mb-0">
                          <a href="#0" class="text-decoration-none text-dark hover:text-primary">{{ $course->title }}</a>
                        </h4>
                        <span class="text-warning fs-4">★</span>
                      </div>

                      <p class="text-muted mb-2" style="max-height: 4.5em; overflow: hidden; text-overflow: ellipsis;">
                        {{ \Illuminate\Support\Str::limit($course->description, 150) }}
                      </p>

                      <p class="text-success fw-bold mb-3">
                        Price: ${{ number_format($course->price, 2) }}
                      </p>

                      <p class="text-gray-700 mb-3">
                        Enrolled Students: {{ $course->students_count ?? 0 }}
                      </p>
                    </div>
                  </div>
                </div>
                @empty
               <div class="tex-center">
                <h4 class="lead">You did not enroll in any Course Yet.</h4>
              </div>     
                
              @endforelse
            </div>
          </div>

        </div>
      </section>

    </div>
</section>

@endsection
