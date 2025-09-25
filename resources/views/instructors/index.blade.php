@extends('layouts.master')



@section('content')

<section class="table-components mt-5">
    <div class="container-fluid">

         <div class="row">
              <div class="col-lg-12">
                <div class="card-style mb-30">
                  <h6 class="mb-10">Data Table</h6>
                 <div class="d-flex justify-content-between align-items-center mb-20">
                    <p class="text-sm mb-0">List of all Instructors</p>
                    <div class="d-flex gap-3">  

                     @can('access reports')
                        <form action="{{ route('report.instructors') }}" method="POST" target="_blank">
                                @csrf
                                <x-report-button />
                       </form>
                       @endcan

                       @can('manage instructors')
                    <a class="btn btn-primary btn-sm" href="{{ route('instructor.create') }}">
                      + Instructor
                    </a>
                    @endcan

                </div>
             </div>

                
                  <livewire:data-table 
                  :model="\App\Models\User::class" 
                  :search-columns="['first_name', 'last_name']" 
                  :columns="['image', 'full_name', 'email', 'gender', 'phone', 'status', 'created_at', 'actions']" 
                  filter-role="instructor"
              />

                </div>
             
              </div>
            
            </div>
    </div>
<section> 


@endsection