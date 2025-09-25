@extends('layouts.master')



@section('content')

<section class="table-components mt-5">
    <div class="container-fluid">

         <div class="row">
              <div class="col-lg-12">
                <div class="card-style mb-30">
                  <h6 class="mb-10">Data Table</h6>
                 <div class="d-flex justify-content-between align-items-center mb-20">
                    <p class="text-sm mb-0">List of all Assignments</p>

                    <div class="d-flex gap-3">  
                     @can('access reports')
                        <form action="{{ route('report.assignments') }}" method="POST" target="_blank">
                                @csrf
                                <x-report-button />
                       </form>
                       @endcan

                    @can('manage assignments')
                    <a class="btn btn-primary btn-sm" href="{{ route('assignment.create') }}">
                      + Assignment
                    </a>
                    @endcan
                </div>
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
                            <h6>Due Time</h6>
                          </th>
                          <th>
                            <h6>Status</h6>
                          </th>
                           <th>
                            <h6>Actions</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @forelse($assignments as $assignment)     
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
                            <p>{{ $assignment->due_date->format('d M Y') }}</p>
                          </td>
                          <td class="min-width">
                            <p>{{ $assignment->due_date->format('h:i A') }}</p>
                          </td>
                          <td class="min-width">
                            <span class="status-btn {{ \Carbon\Carbon::parse($assignment->due_date)->isFuture() ? 'active-btn' : 'close-btn' }}">{{ \Carbon\Carbon::parse($assignment->due_date)->isFuture() ? 'Open' : 'Closed' }}</span>
                          </td>                         
                          <td>
                            <div class="action d-flex">
                              <a href="{{ route('assignment.show', $assignment->id) }}">
                              <li class="trigger Free text-decoration-none" style="list-style: none;">
                                  <i class="lni lni-more"></i>
                               </li>
                               </a>
                               @can('manage assignments')
                               <form action="{{ route('assignment.destroy', $assignment->id) }}" method="POST" onsubmit="confirmation(event)">
                                @csrf
                                @method('DELETE')
                              <button class="text-danger">
                                <i class="lni lni-trash-can"></i>
                              </button>
                              </form>
                              @endcan
                            </div>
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
               {{ $assignments->links('pagination::bootstrap-4') }}
           </div>

    </div>
<section> 


@endsection