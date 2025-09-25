@extends('layouts.master')

@section('content')
    @livewire('chat', ['id' => $id])
@endsection
