@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', $project->name . ' - PT. Dirgantara Indonesia')
@section('body_class', 'project-detail-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'DETAIL PROJECT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">{{ $project->name }}</li>
            </ol>
        </nav>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Project Header --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $project->name }}</h1>
                    <p class="text-gray-600 mt-2">{{ $project->description }}</p>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                        {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : 
                           ($project->status === 'planning' ? 'bg-blue-100 text-blue-800' :
                           ($project->status === 'on-hold' ? 'bg-yellow-100 text-yellow-800' :
                           ($project->status === 'completed' ? 'bg-purple-100 text-purple-800' :
                           'bg-gray-100 text-gray-800'))) }}">
                        {{ ucfirst($project->status) }}
                    </span>
                    <div class="text-xs text-gray-600 mt-2">
                        {{ $project->department }}
                    </div>
                </div>
            </div>

            {{-- Project Info Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Progress</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $project->progress }}%</div>
                    <div class="text-xs text-gray-500 mt-1">{{ $project->documents()->count() }} dokumen</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Mulai</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $project->start_date ? $project->start_date->format('d/m/Y') : '-' }}
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Deadline</div>
                    <div class="text-lg font-semibold {{ $project->isOverdue() ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $project->deadline ? $project->deadline->format('d/m/Y') : '-' }}
                    </div>
                    @if($project->isOverdue())
                        <div class="text-xs text-red-600 font-medium mt-1">Terlambat!</div>
                    @endif
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Owner</div>
                    <div class="text-sm font-semibold text-gray-900">{{ $project->owner->name }}</div>
                    <div class="text-xs text-gray-500">{{ $project->owner->email }}</div>
                </div>
            </div>

            {{-- Progress Bar --}}
            <div class="mt-6">
                <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                    <span>Progress Keseluruhan</span>
                    <span>{{ $project->progress }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="h-3 rounded-full transition-all {{ $project->progress >= 75 ? 'bg-green-600' : ($project->progress >= 50 ? 'bg-blue-600' : 'bg-yellow-600') }}" 
                         style="width: {{ $project->progress }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Documents Section --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Dokumen Project</h2>
                        @if($project->owner_id === $user->id || $project->userCanManageDocuments($user, 'create'))
                            <a href="{{ route('documents.create', ['category' => 'project', 'project_id' => $project->id]) }}" 
                               class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                + Tambah Dokumen
                            </a>
                        @endif
                    </div>

                    @if($documents->count() > 0)
                        <div class="space-y-3">
                            @foreach($documents as $document)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $document->title }}</h3>
                                            <div class="flex items-center space-x-3 mt-2 text-xs text-gray-500">
                                                <span>{{ $document->document_number }}</span>
                                                <span>•</span>
                                                <span>Ver. {{ $document->version }}</span>
                                                <span>•</span>
                                                <span>{{ $document->effective_date ? $document->effective_date->format('d/m/Y') : '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2 ml-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $document->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ ucfirst($document->status) }}
                                            </span>
                                            @if($project->owner_id === $user->id || $project->userCanManageDocuments($user, 'edit'))
                                                <a href="{{ route('documents.edit', ['category' => $document->category, 'document' => $document->id]) }}" 
                                                   class="text-xs text-blue-600 hover:text-blue-800">Edit</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-lg font-medium">Belum ada dokumen</p>
                            <p class="text-sm mt-1">Tambahkan dokumen untuk memulai project</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Members Section --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Tim Project</h2>
                        @if($project->owner_id === $user->id)
                            <button class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                + Undang
                            </button>
                        @endif
                    </div>

                    <div class="space-y-3">
                        {{-- Project Owner --}}
                        <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">
                                {{ substr($project->owner->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900">{{ $project->owner->name }}</div>
                                <div class="text-xs text-gray-500">Project Owner</div>
                            </div>
                        </div>

                        {{-- Members --}}
                        @foreach($members as $member)
                            <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">
                                <div class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center font-semibold">
                                    {{ substr($member->user->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900">{{ $member->user->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        @if($member->can_create && $member->can_edit && $member->can_delete)
                                            Full Access
                                        @elseif($member->can_edit)
                                            Can Edit
                                        @elseif($member->can_create)
                                            Can Create
                                        @else
                                            View Only
                                        @endif
                                    </div>
                                </div>
                                @if($project->owner_id === $user->id)
                                    <button class="text-xs text-red-600 hover:text-red-800">Hapus</button>
                                @endif
                            </div>
                        @endforeach

                        @if($members->count() === 0)
                            <div class="text-center py-6 text-gray-500 text-sm">
                                Belum ada anggota tim
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('proses.bisnis') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Kembali ke Proses Bisnis
            </a>
        </div>
    </main>
</div>
@endsection
