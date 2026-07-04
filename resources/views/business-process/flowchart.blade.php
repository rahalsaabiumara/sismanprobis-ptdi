@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Proses Bisnis - PT. Dirgantara Indonesia')
@section('body_class', 'proses-bisnis-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'PROSES BISNIS - FLOWCHART'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Flowchart</li>
                @if($parentProcess)
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-700">{{ $parentProcess->name }}</li>
                @endif
            </ol>
        </nav>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    @if($parentProcess)
                        {{ $parentProcess->name }}
                    @else
                        Business Process Flowchart
                    @endif
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Visualisasi proses bisnis perusahaan
                </p>
            </div>
        </div>

        {{-- Flowchart Component --}}
        @livewire('business-process-flowchart', ['level' => $level, 'parentId' => $parentProcess?->id])

        {{-- Back Button --}}
        <div class="mt-6 flex items-center justify-between">
            <a href="{{ route('proses.bisnis') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Dashboard Proses Bisnis
            </a>
            
            @if($parentProcess && $parentProcess->parent_id !== null)
                @php
                    $grandParent = \App\Models\BusinessProcess::find($parentProcess->parent_id);
                    // Go back to parent's level (not grandparent's level)
                    $backLevel = $parentProcess->level;
                    $backParentId = $parentProcess->parent_id;
                @endphp
                <a href="{{ route('business-process.flowchart', ['level' => $backLevel, 'parent_id' => $backParentId]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                    </svg>
                    Kembali ke Level Sebelumnya
                    @if($grandParent)
                        ({{ $grandParent->name }})
                    @endif
                </a>
            @elseif($parentProcess && $parentProcess->parent_id === null)
                <a href="{{ route('business-process.flowchart') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                    </svg>
                    Kembali ke Semua Proses
                </a>
            @endif
        </div>
    </main>
</div>

@push('styles')
<style>
    .flowchart-container {
        min-height: 600px;
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        position: relative;
    }
</style>
@endpush
@endsection
