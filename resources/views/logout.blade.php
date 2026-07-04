@extends('layouts.app')

@section('title','Logout — Aplikasi')
@section('body_class','')

@section('content')
  <div class="min-h-screen flex items-center justify-center">
    <div class="p-8 text-center">
      <h3 class="text-xl font-semibold">Anda telah logout.</h3>
      <a href="{{ route('login') }}" class="text-blue-600">Kembali ke login</a>
    </div>
  </div>
@endsection
