
@extends('layouts.master')


@section('content')
<div class="container py-4">

  {{-- Breadcrumbs + Page Actions --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2 mb-sm-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('assignment.list') }}">Assignments</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($assignment->title, 40) }}</li>
      </ol>
    </nav>

    <div class="d-flex gap-2">
      <a href="{{ route('assignment.list') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
      </a>
     @can('manage assignments')
      <a href="{{ route('assignment.edit', $assignment) }}" class="btn btn-outline-info">
        <i class="bi bi-arrow-left"></i> Edit
      </a>
    @endcan
    </div>
  </div>

  {{-- Header Card --}}
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap align-items-start justify-content-between">
        <div class="me-3">
          <h3 class="card-title mb-1">{{ $assignment->title }}</h3>
          <div class="text-muted">
            {{ optional($assignment->course)->title ?? '—' }} • Assigned {{ $assignment->created_at?->diffForHumans() }}
          </div>
        </div>

        {{-- Status Badge --}}
        @php
          $isPastDue = $assignment->due_date && now()->gt($assignment->due_date);
          $status = $submission?->status ?? 'not_submitted';
          $statusMap = [
              'graded' => ['text' => 'Graded', 'class' => 'success'],
              'submitted' => ['text' => 'Submitted', 'class' => 'primary'],
              'in_review' => ['text' => 'In Review', 'class' => 'info'],
              'not_submitted' => ['text' => $isPastDue ? 'Missed' : 'Open', 'class' => $isPastDue ? 'danger' : 'secondary'],
          ];
          $st = $statusMap[$status] ?? $statusMap['not_submitted'];
        @endphp
        <span class="badge bg-{{ $st['class'] }} fs-6 px-3 py-2">{{ $st['text'] }}</span>
      </div>

      {{-- Due + Points + Time Left --}}
      <div class="row g-3 mt-3">
        <div class="col-6 col-md-3">
          <div class="small text-muted">Due</div>
          <div class="fw-semibold">
            {{ $assignment->due_date?->timezone(config('app.timezone'))->format('M d, Y • h:i A') ?? '—' }}
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="small text-muted">Points</div>
          <div class="fw-semibold">{{ $assignment->points ?? '—' }}</div>
        </div>
        <div class="col-12 col-md-6">
          @php
            $start = $assignment->available_from ?? $assignment->created_at;
            $end   = $assignment->due_date;
            $pct   = 0;
            if ($start && $end && $end->gt($start)) {
                $total = $end->diffInSeconds($start);
                $elapsed = now()->isAfter($end) ? $total : now()->diffInSeconds($start, false);
                $pct = max(0, min(100, intval(($elapsed / $total) * 100)));
            }
          @endphp
          <div class="small text-muted d-flex align-items-center justify-content-between">
            <span>Time</span>
            <span class="fw-semibold">
              @if($assignment->due_date)
                {{ now()->lt($assignment->due_date) ? now()->diffForHumans($assignment->due_date, ['parts' => 2, 'short' => true, 'syntax' => \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW]) : 'Past due' }}
              @else
                —
              @endif
            </span>
          </div>
          <div class="progress" role="progressbar" aria-label="Time progress" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar {{ $isPastDue ? 'bg-danger' : '' }}" style="width: {{ $pct }}%"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    {{-- Main Content --}}
    <div class="col-lg-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-body-tertiary">
          <h5 class="mb-0">Description</h5>
        </div>
        <div class="card-body">
          @if($assignment->description)
            {{-- If stored as HTML --}}
            <div class="lh-lg">{!! $assignment->description !!}</div>
          @else
            <p class="text-muted mb-0">No description provided.</p>
          @endif
        </div>
      </div>

      {{-- Submission Section (student view) --}}
      @isset($submission)
        <div class="card shadow-sm">
          <div class="card-header bg-body-tertiary d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Your Submission</h5>
            <div>
              @if($submission->score !== null)
              @php
               $scoreStatus = $submission->score >= ($assignment->points / 2)  ? 'bg-success' : 'bg-danger';
              @endphp
                <span class="badge {{ $scoreStatus }}">Score: {{ $submission->score }} / {{ $assignment->points }}</span>
              @elseif($submission->status === 'submitted')
                <span class="badge bg-primary">Submitted {{ $submission->created_at?->diffForHumans() }}</span>
              @elseif($submission->status === 'in_review')
                <span class="badge bg-info text-dark">In Review</span>
              @endif
            </div>
          </div>
          <div class="card-body">
            @if($submission->comment)
              <div class="mb-3">
                <div class="small text-muted">Comment</div>
                <div class="border rounded p-2">{{ $submission->comment }}</div>
              </div>
            @endif

            {{-- Submitted files --}}
            @if(!empty($submissionFiles) && count($submissionFiles))
              <div class="table-responsive">
                <table class="table table-sm align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>File</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($submissionFiles as $file)
                      <tr>
                        <td class="text-truncate" style="max-width: 360px;">
                          <i class="bi bi-paperclip me-1"></i>
                          {{ $file->file_name ?? basename($file->path) }}
                        </td>
                        <td class="text-end">
                          <a href="{{ $file->getUrl() }}" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                          <a href="{{ route('assignment.media.download', $file->id) }}" class="btn btn-sm btn-outline-primary">Download</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <p class="text-muted mb-0">No files uploaded.</p>
            @endif
          </div>
        </div>
      @endisset

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-body-tertiary">
          <h6 class="mb-0">Details</h6>
        </div>
        <div class="list-group list-group-flush">
          <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div class="small text-muted">Instructor</div>
              <div class="fw-semibold">{{ optional($assignment->course->instructor)->full_name ?? '—' }}</div>
            </div>
            @if($assignment->updated_at && $assignment->updated_at->ne($assignment->created_at))
              <span class="badge bg-light text-muted">Updated {{ $assignment->updated_at->diffForHumans() }}</span>
            @endif
          </div>
          <div class="list-group-item">
            <div class="small text-muted">Visibility</div>
            <div class="fw-semibold">{{ $assignment->is_published ? 'Published' : 'Draft' }}</div>
          </div>
          <div class="list-group-item">
            <div class="small text-muted">Submission Type</div>
            <div class="fw-semibold">{{ ucfirst($assignment->submission_type ?? 'file') }}</div>
          </div>
        </div>
      </div>

      {{-- Attachments from instructor --}}
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Resources</h6>
          @if(!empty($files) && count($files))
            <span class="badge text-bg-secondary">{{ count($files) }}</span>
          @endif
        </div>
        <div class="card-body">
          @if(!empty($files) && count($files))
            <ul class="list-group">
              @foreach($files as $file)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <span class="text-truncate" style="max-width: 240px;">
                    <i class="bi bi-file-earmark-text me-1"></i>
                    {{ $file->file_name ?? basename($file->path) }}
                  </span>
                  <a href="{{ $file->getUrl() }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                </li>
              @endforeach
            </ul>
          @else
            <p class="text-muted mb-0">No resources attached.</p>
          @endif
        </div>
      </div>

      {{-- Submit Work (student) --}}
      @if(auth()->user()->hasRole('student') && $assignment->due_date->isFuture() &&(empty($submission) || ($submission?->status ?? '') === 'not_submitted'))
        <div class="d-grid">
          <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#submitModal">
            <i class="bi bi-upload"></i> Submit Work
          </button>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Submit Modal --}}
<div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('assignment.submit', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="submitModalLabel">Submit Work</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="comment" class="form-label">Comment (optional)</label>
          <textarea name="comment" id="comment" rows="3" class="form-control" placeholder="Any notes for your instructor...">{{ old('comment') }}</textarea>
        </div>
        <div class="mb-3">
          <label for="files" class="form-label">Upload Files</label>
          <input type="file" name="files[]" id="files" class="form-control" multiple>
          <div class="form-text">You can upload multiple files (PDF, DOCX, ZIP, images, etc.).</div>
        </div>

        @error('files.*')
          <div class="alert alert-danger py-2 mb-0">{{ $message }}</div>
        @enderror
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>







@if(auth()->user()->hasRole('instructor'))
  <div class="card shadow-sm m-4">
    <div class="card-header bg-body-tertiary">
      <h5 class="mb-0">Student Submissions</h5>
    </div>
    <div class="card-body">
      @if($allSubmissions->count())
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Student</th>
                <th>Status</th>
                <th>Score</th>
                <th>Files</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($allSubmissions as $sub)
                <tr>
                  <td>{{ $sub->user->full_name }}</td>
                  <td>{{ ucfirst($sub->status) }}</td>
                  <td>{{ $sub->score ?? '-' }} / {{ $assignment->points }}</td>
                  <td>
                    @foreach($sub->getMedia('submission-files') as $f)
                      <a href="{{ $f->getUrl() }}" target="_blank">{{ $f->file_name }}</a><br>
                    @endforeach
                  </td>
                  <td>
                    {{-- grade form --}}
                    <form action="{{ route('assignment.grade', [$assignment->id, $sub->id]) }}" method="POST">
                      @csrf
                      <input type="number" name="score" min="0" max="{{ $assignment->points }}" 
                             value="{{ $sub->score }}" class="form-control form-control-sm mb-1">
                      <button type="submit" class="btn btn-sm btn-success">Grade</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p class="text-muted">No student submissions yet.</p>
      @endif
    </div>
  </div>
@endif


@endsection
