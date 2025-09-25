<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
{
    use WithPagination;

    public $search = '';
    public $model;
    public $searchColumns = [];
    public $view = 'livewire.data-table';
    public $filterRole;
    public array $columns = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = $this->model::query();

        if ($this->filterRole === 'instructor') {
        $query->whereHas('roles', fn($q) => $q->where('name', 'instructor'));
       }

        if ($this->search && $this->searchColumns) {
            $query->where(function($q) {
                foreach ($this->searchColumns as $col) {
                    $q->orWhere($col, 'like', '%'.$this->search.'%');
                }
            });
        }

        $data = $query->paginate(10);

        return view($this->view, compact('data'));
    }
}
