@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Manajemen Project - PT. Dirgantara Indonesia')
@section('body_class', 'projects-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'MANAJEMEN PROJECT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Manajemen Project</li>
            </ol>
        </nav>

        {{-- Header with Create Button --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Manajemen Project</h1>
                <p class="text-gray-600 mt-1">Kelola semua project di PT. Dirgantara Indonesia</p>
            </div>
            @if($user->isMaster())
                <a href="{{ route('projects.create') }}" class="btn-primary">
                    + Tambah Project Baru
                </a>
            @endif
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter Tabs --}}
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px" x-data="{ activeTab: '{{ request('status', 'all') }}' }">
                    <a href="{{ route('projects.index') }}" 
                       class="px-6 py-3 border-b-2 font-medium text-sm"
                       :class="activeTab === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                        Semua Project
                    </a>
                    <a href="{{ route('projects.index', ['status' => 'active']) }}" 
                       class="px-6 py-3 border-b-2 font-medium text-sm"
                       :class="activeTab === 'active' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                        Aktif
                    </a>
                    <a href="{{ route('projects.index', ['status' => 'planning']) }}" 
                       class="px-6 py-3 border-b-2 font-medium text-sm"
                       :class="activeTab === 'planning' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                        Planning
                    </a>
                    <a href="{{ route('projects.index', ['status' => 'completed']) }}" 
                       class="px-6 py-3 border-b-2 font-medium text-sm"
                       :class="activeTab === 'completed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                        Selesai
                    </a>
                </nav>
            </div>
        </div>

        {{-- Projects List --}}
        @if($projects->count() > 0)
            <div class="space-y-4">
                @foreach($projects as $project)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $project->name }}</h3>
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                                            @if($project->status === 'active') bg-green-100 text-green-800
                                            @elseif($project->status === 'planning') bg-blue-100 text-blue-800
                                            @elseif($project->status === 'completed') bg-gray-100 text-gray-800
                                            @elseif($project->status === 'on-hold') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($project->status) }}
                                        </span>
                                        @if($project->isOverdue())
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                Overdue
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-600 mb-3">{{ $project->description }}</p>
                                    <div class="flex items-center space-x-6 text-sm text-gray-500">
                                        @if($project->start_date)
                                            <span>
                                                <strong>Mulai:</strong> {{ $project->start_date->format('d/m/Y') }}
                                            </span>
                                        @endif
                                        @if($project->deadline)
                                            <span class="{{ $project->isOverdue() ? 'text-red-600 font-semibold' : '' }}">
                                                <strong>Deadline:</strong> {{ $project->deadline->format('d/m/Y') }}
                                            </span>
                                        @endif
                                        @if($project->creator)
                                            <span>
                                                <strong>Dibuat oleh:</strong> {{ $project->creator->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($user->isMaster())
                                    <div class="flex items-center space-x-2 ml-4">
                                        <a href="{{ route('projects.edit', $project) }}" 
                                           class="btn-secondary text-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger text-sm">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            {{-- Progress Bar --}}
                            <div class="mt-4">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700">Progress</span>
                                    <span class="font-semibold text-gray-900">{{ $project->progress }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="h-3 rounded-full transition-all
                                        @if($project->progress >= 75) bg-green-600
                                        @elseif($project->progress >= 50) bg-blue-600
                                        @elseif($project->progress >= 25) bg-yellow-600
                                        @else bg-red-600
                                        @endif" 
                                         style="width: {{ $project->progress }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $projects->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada project</h3>
                <p class="text-gray-500 mb-4">Mulai dengan membuat project baru</p>
                @if($user->isMaster())
                    <a href="{{ route('projects.create') }}" class="btn-primary">
                        + Tambah Project Baru
                    </a>
                @endif
            </div>
        @endif

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ session('previous_url', route('dashboard')) }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                Kembali
            </a>
        </div>
    </main>
</div>
@endsection
