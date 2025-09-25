@extends('layouts.master')

@section('content')
<section class="container my-5">
    <div class="row g-4">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Courses</h2>
                </div>
              </div>
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">
                        <a href="{{ route('course.list') }}">Courses</a>
                      </li>
                      <li class="breadcrumb-item active" aria-current="page">
                        Details
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

        <!-- Course Image -->
        <div class="col-md-5">
            <img src="{{ $course->getFirstMediaUrl('course-image') }}" alt="{{ $course->title }}"
                class="img-fluid rounded shadow-sm" style="height: 320px; object-fit: cover; width: 100%;">
        </div>

        <!-- Course Info -->
        <div class="col-md-7 d-flex flex-column">
            <h1 class="mb-3 fw-bold">{{ $course->title }}</h1>

            <div class="d-flex align-items-center mb-3">
                <img src="{{ $course->instructor->getFirstMediaUrl('instructor-image') }}" 
                     alt="{{ $course->instructor->full_name }}"
                     class="rounded-circle me-3"
                     style="width:50px; height:50px; object-fit: cover;">
                <div>
                    <p class="mb-0">Instructor</p>
                    <h5 class="mb-0">{{ $course->instructor->full_name }}</h5>
                </div>
            </div>

            <!-- Rating Stars -->
            <div class="mb-3">
                @php
                    $stars = 5; // max stars
                    $rating = $course->rating ?? 4; // example rating or fallback
                @endphp
                @for ($i = 1; $i <= $stars; $i++)
                    @if ($i <= $rating)
                        <span class="text-warning fs-4">★</span>
                    @else
                        <span class="text-muted fs-4">☆</span>
                    @endif
                @endfor
            </div>

            <!-- Description -->
            <p class="mb-4" style="max-height: 220px; overflow-y: auto; white-space: pre-line;">
                {!! nl2br(e($course->description)) !!}
            </p>

            <!-- Price -->
            <h4 class="text-success fw-bold mb-4">
                Price: ${{ number_format($course->price, 2) }}
            </h4>

            <!-- Enrolled Students -->
            <p class="mb-4 text-secondary">
                Enrolled Students: {{ $course->students_count ?? 0 }}
            </p>

            <!-- Enroll Button -->
            @php
              $isEnrolled = $course->students->contains('id', auth()->id());
              $user = auth()->user();
           @endphp

           @if (! $isEnrolled && ! $user->hasRole('instructor'))
            <form action="{{ route('course.enroll', $course->id) }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    Enroll Now
                </button>
            </form>
            @endif
        </div>
    </div>
</section>




@if ($course->instructor_id == auth()->id() || $course->students->contains('id', auth()->id()))
    
<section class="table-components mt-5">
    <div class="container-fluid">

         <div class="row">
              <div class="col-lg-12">
                <div class="card-style mb-30">
                  <h6 class="mb-10">Data Table</h6>
                 <div class="d-flex justify-content-between align-items-center mb-20">
                    <p class="text-sm mb-0">All Assignments for this Course</p>
                </div>
                  <div class="table-wrapper table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>
                            <h6>#</h6>
                          </th>
                          <th>
                            <h6>Title</h6>
                          </th>
                          <th>
                            <h6>Course</h6>
                          </th>
                          <th>
                            <h6>Instructor</h6>
                          </th>
                          <th>
                            <h6>Due Date</h6>
                          </th>
                          <th>
                            <h6>Status</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @forelse($course->assignments as $assignment)     
                        <tr>
                          <td class="min-width">
                            <p>{{ $loop->index + 1 }}</p>
                          </td> 
                          <td class="min-width">
                           <p> {{ $assignment->title }} </p>
                        </td>
                          <td class="min-width">
                            <p> {{ $assignment->course->title }} </p>
                          </td>
                          <td class="min-width">
                            <p>{{ $assignment->course->instructor->full_name }}</p>
                          </td>
                          <td class="min-width">
                            <p>{{ $assignment->due_date }}</p>
                          </td>
                          <td class="min-width">
                            <span class="status-btn {{ \Carbon\Carbon::parse($assignment->due_date)->isFuture() ? 'active-btn' : 'close-btn' }}">{{ \Carbon\Carbon::parse($assignment->due_date)->isFuture() ? 'Open' : 'Closed' }}</span>
                          </td>                         
                        </tr>
                        @empty
                           <tr>
                            <td colspan="9" class="text-center text-muted text-small">No Assignments Available Yet</td>
                            </tr>
                        @endforelse
                        <!-- end table row -->
                      </tbody>
                    </table>
                    <!-- end table -->
                  </div>
                </div>
                <!-- end card -->
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->

            <div class="d-flex justify-content-center mt-5">
               {{-- {{ $assignments->links('pagination::bootstrap-4') }} --}}
           </div>

    </div>
<section> 

  @endif


@endsection
