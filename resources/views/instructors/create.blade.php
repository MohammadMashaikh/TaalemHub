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


@endsection

@section('content')
    
  <!-- ========== section start ========== -->
<section class="section mt-5">
  <div class="container-fluid">
    <div class="col-md-6">
    <div class="title mb-5">
        <h2>Add Instructor</h2>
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


      <form action="{{ route('instructor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="first_name">First Name</label>
                          <input type="text" name="first_name" id="first_name" placeholder="First Name" value="{{ old('first_name') }}"/>
                          <x-input-error :messages="$errors->get('first_name')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="last_name">Last Name</label>
                          <input type="text" name="last_name" id="last_name" placeholder="Last Name" value="{{ old('last_name') }}"/>
                          <x-input-error :messages="$errors->get('last_name')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                      <!-- end col -->
                      <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="email">Email</label>
                          <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}"/>
                          <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                       <div class="col-lg-6">
                          <div class="select-style-1">
                              <label>Category</label>
                              <div class="select-position">
                                  <select name="category_id">
                                      <option value="">Select Category</option>
                                      @foreach ($categories as $category)
                                          <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                      @endforeach
                                      
                                  </select>
                              </div>
                              <x-input-error :messages="$errors->get('category_id')" class="mt-2 text-sm text-danger" />
                          </div>
                      </div>

                      <!-- end col -->
                      <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="password">Password</label>
                          <input type="password" name="password" id="password" placeholder="Password" />
                          <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                       <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="password">Confirm Password</label>
                          <input type="password" name="password_confirmation" id="password" placeholder="Confirm Password" />
                          <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="input-style-1">
                          <label for="phone">Phone</label>
                          <input type="text" name="phone" id="phone" placeholder="Phone" value="{{ old('phone') }}"/>
                          <x-input-error :messages="$errors->get('phone')" class="mt-2 text-sm text-danger" />
                        </div>
                      </div>

                      <div class="col-lg-6">
                          <div class="select-style-1">
                              <label>Gender</label>
                              <div class="select-position">
                                  <select name="gender">
                                      <option value="">Select Gender</option>
                                      <option value="Male">Male</option>
                                      <option value="Female">Female</option>
                                  </select>
                              </div>
                              <x-input-error :messages="$errors->get('gender')" class="mt-2 text-sm text-danger" />
                          </div>
                      </div>

                      <div class="col-lg-12">
                          <div class="select-style-1">
                              <label>Status</label>
                              <div class="select-position">
                                  <select name="status">
                                      <option value="">Select Status</option>
                                      <option value="Active">Active</option>
                                      <option value="InActive">InActive</option>
                                  </select>
                              </div>
                              <x-input-error :messages="$errors->get('status')" class="mt-2 text-sm text-danger" />
                          </div>
                      </div>


                        <div class="row">
                            <div class="col-lg-6">
                                <div class="input-style-1">
                                    <label for="image">Personal Image</label>
                                    <input type="file" name="image" id="image" class="form-control" accept="image/*" value="{{ old('image') }}"/>
                                    <x-input-error :messages="$errors->get('image')" class="mt-2 text-sm text-danger" />
                                </div>
                                <div class="mt-2 mb-3">
                                    <img id="preview-image" src="#" alt="Preview" style="max-height: 150px; display: none; border-radius: 10px;" />
                                </div>
                                
                            </div>
                        </div>
               
                      <div class="col-12">
                        <div class="button-group d-flex justify-content-center flex-wrap">
                          <button class="main-btn primary-btn btn-hover w-100 text-center">
                            Create
                          </button>
                        </div>
                      </div>
                    </div>
                    <!-- end row -->
                  </form>

        </div>
        </section>




@endsection