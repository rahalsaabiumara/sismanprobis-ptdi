@extends('layouts.app')

@section('title', 'Documents')
@section('body_class', 'p-4')

@section('content')
    <div class="container">
        <h1>Documents</h1>
        @livewire('documents')
    </div>
@endsection
