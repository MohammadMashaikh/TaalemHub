
  @extends('layouts.master')

  @section('content')
  <section class="section">
    <div class="container-fluid">
      <div class="title-wrapper pt-30 mb-5">
        <h2>Dashboard</h2>
      </div>

      {{-- ✅ Super Admin Dashboard --}}
      @role('super-admin')
        @include('dashboard.super-admin')
      @endrole

      {{-- ✅ Instructor Dashboard --}}
      @role('instructor')
        @include('dashboard.instructor')
      @endrole

      {{-- ✅ Student Dashboard --}}
      @role('student')
        @include('dashboard.student')
      @endrole
    </div>
  </section>
  @endsection
