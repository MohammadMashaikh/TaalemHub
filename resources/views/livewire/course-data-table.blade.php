<div>
    <!-- Search -->
    <div class="header-search d-none d-md-flex mb-3">
        <input type="text" wire:model.live="search" placeholder="Search courses..." class="form-control" />
    </div>

    <!-- Cards -->
    <div class="cards-styles">
        <div class="row">
            @foreach ($courses as $course)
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
                                    <a href="{{ route('course.show', $course->id) }}" class="text-decoration-none text-dark hover:text-primary">{{ $course->title }}</a>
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

                            @php
                                $user = auth()->user();
                            @endphp

                            @if (! $user->hasRole('instructor'))
                                <form action="{{ route('course.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Enroll</button>
                            </form>
                            @endif
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $courses->links() }}
    </div>
</div>
