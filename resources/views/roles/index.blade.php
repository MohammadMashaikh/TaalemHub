@extends('layouts.master')



@section('content')

<section class="table-components mt-5">
    <div class="container-fluid">

         <div class="row">
              <div class="col-lg-12">
                <div class="card-style mb-30">
                  <h6 class="mb-10">Data Table</h6>
                 <div class="d-flex justify-content-between align-items-center mb-20">
                    <p class="text-sm mb-0">List of all Roles</p>
                    {{-- @can('manage instructors') --}}
                    <a class="btn btn-primary btn-sm" href="{{ route('role.create') }}">
                      + Role
                    </a>
                    {{-- @endcan --}}
                </div>
                  <div class="table-wrapper table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>
                            <h6>#</h6>
                          </th>
                          <th>
                            <h6>Role Name</h6>
                          </th>
                          <th>
                            <h6>Permissions</h6>
                          </th>
                          <th>
                            <h6>Created At</h6>
                          </th>
                           <th>
                            <h6>Actions</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @forelse($roles as $role)        
                        <tr>
                          <td class="min-width">
                            <p>{{ $loop->index + 1 }}</p>
                          </td> 
    
                          </td>
                          <td class="min-width">
                            <p>{{ $role->name }}</p>
                          </td>
                          <td class="min-width">
                            @php
                                $permissions = $role->permissions;
                                $firstThree = $permissions->take(3);
                                $extraCount = $permissions->count() - $firstThree->count();
                            @endphp

                            @foreach ($firstThree as $permission)
                                <button class="d-inline-block me-1 btn btn-info btn-sm rounded-md">{{ $permission->name }}</button>
                            @endforeach

                            @if ($extraCount > 0)
                                <span class="badge bg-secondary">+{{ $extraCount }} more</span>
                            @endif
                        </td>
                           <td class="min-width">
                            <p>{{ $role->created_at ? $role->created_at->format('d M Y') : 'N/A'}}</p>
                          </td>
                          <td>
                            <div class="action d-flex">
                              {{-- <a href="{{ route('instructor.show', $instructor) }}"> --}}
                              <li class="trigger Free text-decoration-none" style="list-style: none;">
                                  <i class="lni lni-eye"></i>
                               </li>
                               </a>
                              <button class="text-danger">
                                <i class="lni lni-trash-can"></i>
                              </button>
                              <a href="{{ route('role.edit', $role->id) }}">
                                 <i class="lni lni-squarespace"></i>
                              </a>
                            </div>
                          </td>
                        </tr>
                        @empty
                           <tr>
                            <td colspan="9" class="text-center text-muted text-small">No Roles Available Yet</td>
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
          {{ $roles->links('pagination::bootstrap-4') }}
        </div>

    </div>
<section> 


@endsection