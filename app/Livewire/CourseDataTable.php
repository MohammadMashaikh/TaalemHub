<?php

namespace App\Livewire;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CourseDataTable extends Component
{

    use WithPagination;

    public $search;

    
    public function render()
    {
        $search = $this->search;

        $courses = Course::withCount('students')
        ->when($this->search, function ($query) use ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        })
        ->paginate(12);

        return view('livewire.course-data-table', compact('courses'));
    }
}
