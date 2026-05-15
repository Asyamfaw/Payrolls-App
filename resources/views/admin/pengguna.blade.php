@extends('layouts.app')

@section('page-title', 'Users')
@section('page-subtitle', 'Manage all system users and accounts.')

@section('content')
    @livewire('admin.user')
@endsection
