@extends('layouts.app')

@section('page-title', 'Attendance')
@section('page-subtitle', 'View employee attendance records.')

@section('content')
    @livewire('admin.attendance')
@endsection