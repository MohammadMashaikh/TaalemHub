@extends('layouts.master')


@section('content')



<section class="section mt-5">
  <div class="container-fluid">
   <div class="col-md-6">
    <div class="title mb-5">
        <h2>Edit Role</h2>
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


<form action="{{ route('role.update', $role->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <!-- Role Name -->
    <div class="mb-4">
        <label for="name" class="form-label">Role Name</label>
        <input class="form-control" type="text" name="name" id="name" placeholder="Role Name" value="{{ old('name', $role->name) }}">
    </div>

    <hr>

    <!-- Permissions Section -->
    <div class="row">
        @php
            $grouped = collect($permissions)->groupBy(function($perm) {
                return \Illuminate\Support\Str::after($perm->name, ' ');
            });
        @endphp

        @foreach ($grouped as $entity => $perms)
            <div class="col-md-4 mb-4">
                <strong class="d-block mb-2 text-capitalize">{{ $entity }}</strong>
                @foreach ($perms as $permission)
                    <div class="form-check">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            name="permissions[]" 
                            value="{{ $permission->id }}" 
                            id="perm_{{ $permission->id }}"
                            {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="perm_{{ $permission->id }}">
                            {{ \Illuminate\Support\Str::title(\Illuminate\Support\Str::before($permission->name, ' ')) }}
                        </label>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="text-center">
         <button type="submit" class="btn btn-primary mt-3">Update Role</button>
    </div>
</form>



    
@endsection