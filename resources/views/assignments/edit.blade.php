@extends('layouts.master')



@include('assignments.create_js')

@section('content')
    
  <!-- ========== section start ========== -->
<section class="section mt-5">
  <div class="container-fluid">

     {{-- Breadcrumbs + Page Actions --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2 mb-sm-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('assignment.list') }}">Assignments</a></li>
        <li class="breadcrumb-item"><a href="{{ route('assignment.show', $assignment->id) }}">Show</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($assignment->title, 40) }}</li>
      </ol>
    </nav>

    <div class="d-flex gap-2">
      <a href="{{ route('assignment.show', $assignment->id) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>
  </div>


    <div class="col-md-6">
    <div class="title mb-5">
        <h2>Edit Assignment</h2>
    </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please solve those erros below:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <form action="{{ route('assignment.update', $assignment->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

  <div class="row">
    <div class="col-lg-3">
        <div class="input-style-1">
            <label>Course</label>
            <div class="select-position">
            <input type="text" value="{{ $assignment->course->title }}" disabled>
            <input type="hidden" name="course_id" value="{{ $assignment->course_id }}">
            </div>
             <x-input-error :messages="$errors->get('course_id')" class="mt-2 text-sm text-danger" />
         </div>
    </div>


    <div class="col-lg-3">
         <div class="input-style-1">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $assignment->title) }}" placeholder="Enter Title" />
            <x-input-error :messages="$errors->get('title')" class="mt-2 text-sm text-danger" />
        </div>
    </div>

    <div class="col-lg-3">
            <div class="input-style-2">
                <label for="due_date">Due Date</label>
                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $assignment->due_date->format('Y-m-d')) }}"/>
                <span class="icon"><i class="lni lni-chevron-down"></i></span>   
                        
            </div>
            <x-input-error :messages="$errors->get('due_date')" class="mt-2 text-sm text-danger" /> 
     </div>

      <div class="col-lg-3">
         <div class="input-style-1">
            <label for="points">Points</label>
            <input type="number" name="points" id="points" min="0" value="{{ old('points', $assignment->points) }}"/>
            <x-input-error :messages="$errors->get('points')" class="mt-2 text-sm text-danger" />
        </div>
    </div>
</div>


    <div class="row">
        <div class="col-lg-12">
             <div class="input-style-1">
                <label for="description">Description</label>
                <textarea name="description" id="description" placeholder="Enter Description" rows="5">{{ old('description', $assignment->description) }}</textarea>     
                <x-input-error :messages="$errors->get('description')" class="mt-2 text-sm text-danger" />       
            </div>
            
        </div>        
    </div>


   <div class="row">
    <div class="col-lg-12">
        <div class="input-style-2">
            <label for="attachments">Attachments</label>

            <div id="attachments-container">
                @php
                    $attachments = old('attachments', [[]]);
                @endphp

                @foreach ($attachments as $index => $attachment)
                    <div class="attachment-row row mb-2">
                        <div class="col-md-5">
                            <input type="text" name="attachments[{{ $index }}][name]" class="form-control" placeholder="Attachment name" value="{{ $attachment['name'] ?? '' }}" />
                        </div>
                        <div class="col-md-5">
                            <input type="file" name="attachments[{{ $index }}][file]" class="form-control" />
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <x-input-error :messages="$errors->get('attachments')" class="mt-2 text-sm text-danger" />
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-20">
    <p class="text-sm mb-0"></p>
    <button type="button" class="btn btn-primary btn-sm" id="add-attachment-btn">
        + Attachment
    </button>
</div>



    <li class="text-center" style="list-style: none;">
        <button type="submit" class="main-btn primary-btn-outline rounded-full btn-hover">Update</button>
    </li>
</form>

</div>
</section>


@endsection

