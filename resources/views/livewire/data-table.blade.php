<div>
    <div class="header-search d-none d-md-flex mb-3">
        <input type="text" wire:model.live="search" placeholder="Search Instructors..." class="form-control" />
    </div>

  <div class="table-wrapper table-responsive">
    <table class="table">
        <thead>
            @if($data->count())
            <tr>
                @foreach($columns as $col)
                    <th><h6>{{ ucfirst(str_replace('_',' ',$col)) }}</h6></th>
                @endforeach

            </tr>
            @else
            <tr>
                <th colspan="10" class="text-center">No records found</th>
            </tr>
            @endif
        </thead>
        <tbody>
          @foreach($data as $row)
            <tr>
                @foreach($columns as $col)
                    <td class="min-width">
                        @if($col === 'image')
                            <div class="employee-image">
                                <img src="{{ $row->getFirstMediaUrl('instructor-image') }}" alt="{{ $row->full_name }}">
                            </div>

                        @elseif($col === 'full_name')
                            {{ $row->full_name }}

                        @elseif($col === 'gender' && $row->$col)
                            {{ ucfirst($row->$col) }}

                        @elseif($col === 'status')
                            <span class="status-btn {{ $row->$col === 'Active' ? 'active-btn' : 'close-btn' }}">
                                {{ $row->$col }}
                            </span>

                        @elseif($col === 'created_at' && $row->$col)
                            {{ $row->$col->format('d M Y') }}

                        @elseif($col === 'actions')
                            <div class="action d-flex gap-2">
                                {{-- <li class="trigger Free text-decoration-none" style="list-style: none;"><i class="lni lni-more"></i>
                                </li> --}}
                               @if(auth()->user()->hasRole('student') || auth()->user()->hasRole('super-admin'))
                                <li class="trigger Free text-decoration-none" style="list-style: none;">
                                   <a href="{{ route('chat', $row->id) }}" class="btn btn-sm btn-outline-primary">
                                            Chat with Instructor
                                   </a>
                                </li>
                               @endif 
                                @can('manage instructors')
                                <form action="{{ route('instructor.delete', $row->id) }}" method="POST" onsubmit="confirmation(event)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger">
                                        <i class="lni lni-trash-can"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                            
                        @else
                            {{ $row->$col }}
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach

        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-5">
        {{ $data->links() }}
    </div>
    
</div>

</div>