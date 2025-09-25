@extends('layouts.master')


@section('custom-css')
    <style>
    .custom-file-input-wrapper {
    position: relative;
    overflow: hidden;
    display: inline-block;
    width: 100%;
}

.custom-file-input-wrapper input[type="file"] {
    position: absolute;
    font-size: 100px;
    opacity: 0;
    right: 0;
    top: 0;
    width: 100%;
    cursor: pointer;
}

.custom-file-label {
    display: inline-block;
padding: 12px 20px;
    background-color: #f0f0f0;
    border-radius: 6px;
    width: 100%;
    text-align: center;
    cursor: pointer;
    color: #333;
}

    </style>
@endsection

@section('custom-js')
    <script>
   document.getElementById("image").addEventListener("change", function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById("preview-image");
            preview.src = URL.createObjectURL(file);
            preview.style.display = "block";
        }
    });
</script>



<script>

$(document).ready(function () {
    let category_id = $('#category_id');

    category_id.on("change", function () {
        let id = $(this).val();
        const url = "{{ route('course.getInstructorsByCategory', ['id' => ':id']) }}".replace(':id', id);

         if (!id) {
            $('#instructor-wrapper').hide();
            container.html('');
            return;
        }

        $.ajax({
            type: "get",
            url: url,
            success: function (response) {
                console.log(response);
                
                $('#instructor-wrapper').show();

                let container = $('#select-container');
                container.html('');

                let options = `<option value="">Select Instructor</option>`;

                response.forEach(instructor => {
                    options += `<option value="${instructor.id}">${instructor.full_name}</option>`;
                });

                container.append(options);
            }
        });
    });

    
});


</script>


@endsection


@section('content')
    
  <!-- ========== section start ========== -->
<section class="section mt-5">
  <div class="container-fluid">
    <div class="col-md-6">
    <div class="title mb-5">
        <h2>Add Course</h2>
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


    <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
    
  <div class="row">
    <div class="col-lg-4">
        <div class="select-style-1">
            <label>Category</label>
            <div class="select-position">
                <select name="category_id" id="category_id">
                    <option value="">Select category</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
             <x-input-error :messages="$errors->get('category_id')" class="mt-2 text-sm text-danger" />
         </div>
    </div>

    <div class="col-lg-4" id="instructor-wrapper" style="display: none">
        <div class="select-style-1">
            <label for="">Instructor</label>
            <div class="select-position">
                <select name="instructor_id" id="select-container">         

                </select>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
         <div class="input-style-1">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="Enter Title" />
            <x-input-error :messages="$errors->get('title')" class="mt-2 text-sm text-danger" />
        </div>
    </div>
</div>


    <div class="row">
        <div class="col-lg-12">
             <div class="input-style-1">
                <label for="description">Description</label>
                <textarea name="description" id="description" placeholder="Enter Description" rows="5">{{ old('description') }}</textarea>     
                <x-input-error :messages="$errors->get('description')" class="mt-2 text-sm text-danger" />       
            </div>
            
        </div>        
    </div>


    <div class="row">
          <div class="col-lg-6">
            <div class="input-style-2">
                <label for="start_date">Start Date</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', now()->toDateString()) }}"/>
                <span class="icon"><i class="lni lni-chevron-down"></i></span>   
                        
            </div>
            <x-input-error :messages="$errors->get('start_date')" class="mt-2 text-sm text-danger" /> 
        </div>

        <div class="col-lg-6">
            <div class="input-style-2">
                <label for="end_date">End Date</label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"/>
                <span class="icon"><i class="lni lni-chevron-down"></i></span>
                
            </div>
            <x-input-error :messages="$errors->get('end_date')" class="mt-2 text-sm text-danger" />
        </div>
    </div>


    <div class="row">
      <div class="col-lg-6">
        <div class="input-style-1">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" placeholder="Enter Price" />
            <x-input-error :messages="$errors->get('price')" class="mt-2 text-sm text-danger" />
        </div>
     </div>

       <div class="col-lg-6">
            <div class="select-style-1">
                <label>Status</label>
                  <div class="select-position">
                    <select name="status">
                        <option value="">Select Status</option>
                        @foreach (\App\Enums\CourseStatusEnums::cases() as $status)
                            <option value="{{ $status->value }}" {{ old('status', $openStatus->value) == $status->value ? 'selected' : ''}}>{{ $status->value }}</option>
                        @endforeach
                    </select>
                </div>
                <x-input-error :messages="$errors->get('status')" class="mt-2 text-sm text-danger" />
            </div>
        </div>
    </div>

  <div class="row">
    <div class="col-lg-12">
        <div class="input-style-1">
            <label for="image">Course Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" value="{{ old('image') }}"/>
            <x-input-error :messages="$errors->get('image')" class="mt-2 text-sm text-danger" />
        </div>
        <div class="mt-2">
            <img id="preview-image" src="#" alt="Preview" style="max-height: 150px; display: none; border-radius: 10px;" />
        </div>
         
    </div>
   
</div>

    <li class="text-center" style="list-style: none;">
        <button type="submit" class="main-btn primary-btn-outline rounded-full btn-hover">Create</button>
    </li>
</form>

</div>
</section>




@endsection