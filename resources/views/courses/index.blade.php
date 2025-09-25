@extends('layouts.master')

@section('content')

<section class="table-components mt-5">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title d-flex gap-5">
                        <h2>Courses</h2>
                        
                        @can('access reports')
                        <form action="{{ route('report.courses') }}" method="POST" target="_blank">
                                @csrf
                                <x-report-button />
                       </form>
                       @endcan
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Courses</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Livewire Courses Table -->
        <livewire:course-data-table />

    </div>
</section>

@endsection
