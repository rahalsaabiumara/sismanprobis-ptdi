@extends('layouts.app')

@section('title','Quality Management System - Danantara Indonesia')
@section('body_class','qms-body')

@section('content')
  <div class="min-h-screen py-8">
  <header class="navbar max-w-6xl mx-auto px-4 flex items-center justify-center relative">
      <img src="{{ asset('assets/logo2.jpeg') }}" alt="Danantara Logo" class="danantara-logo absolute left-4">
      <div class="header-inner text-center">
        <h1 class="text-2xl font-bold text-white">QUALITY MANAGEMENT SYSTEM</h1>
        <h3 class="text-white/80">DIRECTORATE PRODUCTION</h3>
      </div>
    </header>

    <div class="layout max-w-6xl mx-auto mt-8 flex gap-6 px-4">
      <aside class="sidebar w-64 space-y-2">
        <a href="#" class="block p-2 rounded bg-white/10 text-white">HOME</a>
        <a href="#" class="block p-2 rounded text-white/80">QUALITY MANUAL</a>
        <a href="#" class="block p-2 rounded text-white/80">QUALITY PROCEDURES</a>
        <a href="#" class="block p-2 rounded text-white/80">QUALITY WORK INSTRUCTION</a>
        <a href="#" class="block p-2 rounded text-white/80">MANUAL FORM</a>
        <a href="#" class="block p-2 rounded text-white/80">QUALITY PLAN</a>
        <a href="#" class="block p-2 rounded text-white/80">QUALITY STANDARD</a>
        <a href="#" class="block p-2 rounded text-white/80">INTERNAL AUDIT</a>
        <a href="#" class="block p-2 rounded text-white/80">FORMS</a>
        <a href="#" class="block p-2 rounded text-white/80">CONTACT</a>
        <a href="{{ route('sistemmanajemen') }}" class="block p-2 rounded bg-white/10 text-white">KEMBALI</a>
      </aside>

      <main class="content flex-1 bg-white/10 p-4 rounded">
        <table class="w-full bg-white rounded overflow-hidden">
          <thead class="bg-blue-800 text-white">
            <tr>
              <th class="p-2 text-left">Document</th>
              <th class="p-2 text-left">Issue</th>
              <th class="p-2 text-left">Amendment</th>
              <th class="p-2 text-left">Description</th>
              <th class="p-2 text-left">Issue Date</th>
            </tr>
          </thead>
          <tbody class="text-black">
            <tr>
              <td class="p-2">19-QP-DP4.218</td>
              <td class="p-2">0</td>
              <td class="p-2">14</td>
              <td class="p-2">Amend 3</td>
              <td class="p-2">26/05/2025</td>
            </tr>
          </tbody>
        </table>
      </main>
    </div>
  </div>
@endsection
