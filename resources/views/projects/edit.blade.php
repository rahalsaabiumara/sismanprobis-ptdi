@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Edit Project - PT. Dirgantara Indonesia')
@section('body_class', 'projects-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'EDIT PROJECT'])

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('projects.index') }}" class="hover:text-blue-600">Manajemen Project</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Edit Project</li>
            </ol>
        </nav>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Project</h2>

            {{-- Current Project Info --}}
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-600 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Data Project Saat Ini
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama Project:</p>
                        <p class="font-semibold text-gray-900">{{ $project->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status:</p>
                        <p class="font-semibold">
                            <span class="px-3 py-1 text-xs rounded-full
                                @if($project->status === 'active') bg-green-100 text-green-800
                                @elseif($project->status === 'planning') bg-blue-100 text-blue-800
                                @elseif($project->status === 'completed') bg-gray-100 text-gray-800
                                @elseif($project->status === 'on-hold') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Progress:</p>
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full 
                                    @if($project->progress >= 75) bg-green-600
                                    @elseif($project->progress >= 50) bg-blue-600
                                    @elseif($project->progress >= 25) bg-yellow-600
                                    @else bg-red-600
                                    @endif" 
                                     style="width: {{ $project->progress }}%"></div>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $project->progress }}%</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Deadline:</p>
                        <p class="font-semibold text-gray-900 {{ $project->isOverdue() ? 'text-red-600' : '' }}">
                            {{ $project->deadline ? $project->deadline->format('d/m/Y') : '-' }}
                            @if($project->isOverdue())
                                <span class="text-xs">(Overdue)</span>
                            @endif
                        </p>
                    </div>
                </div>
                @if($project->description)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">Deskripsi:</p>
                        <p class="text-gray-900 mt-1">{{ $project->description }}</p>
                    </div>
                @endif
            </div>

            <form action="{{ route('projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Project Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Project <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $project->name) }}"
                               required
                               placeholder="Contoh: Pengembangan Pesawat N219 Gen-2"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Project
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  placeholder="Deskripsi lengkap tentang project..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                            <option value="planning" {{ old('status', $project->status) === 'planning' ? 'selected' : '' }}>Planning</option>
                            <option value="active" {{ old('status', $project->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="on-hold" {{ old('status', $project->status) === 'on-hold' ? 'selected' : '' }}>On Hold</option>
                            <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $project->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Department --}}
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">
                            Department <span class="text-red-500">*</span>
                        </label>
                        <select name="department" 
                                id="department" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('department') border-red-500 @enderror">
                            <option value="">-- Pilih Department --</option>
                            <option value="GR400" {{ old('department', $project->department) === 'GR400' ? 'selected' : '' }}>GR400</option>
                            <option value="GR3000" {{ old('department', $project->department) === 'GR3000' ? 'selected' : '' }}>GR3000</option>
                            <option value="IT" {{ old('department', $project->department) === 'IT' ? 'selected' : '' }}>IT</option>
                        </select>
                        @error('department')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Project hanya akan terlihat oleh user dengan department yang sama</p>
                    </div>

                    {{-- Progress (Auto-calculated, read-only) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Progress (Otomatis berdasarkan dokumen)
                        </label>
                        <div class="w-full bg-gray-200 rounded-lg h-8 flex items-center px-3">
                            <div class="bg-blue-600 h-4 rounded" style="width: {{ $project->progress }}%"></div>
                            <span class="ml-3 text-sm font-semibold text-gray-700">{{ $project->progress }}%</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Progress dihitung otomatis berdasarkan jumlah dokumen aktif dalam project</p>
                    </div>

                    {{-- Dates --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Start Date --}}
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Mulai
                            </label>
                            <input type="date" 
                                   name="start_date" 
                                   id="start_date" 
                                   value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('start_date') border-red-500 @enderror">
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Deadline --}}
                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">
                                Deadline
                            </label>
                            <input type="date" 
                                   name="deadline" 
                                   id="deadline" 
                                   value="{{ old('deadline', $project->deadline ? $project->deadline->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('deadline') border-red-500 @enderror">
                            @error('deadline')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Metadata --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Informasi Project</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <p><strong>Dibuat oleh:</strong> {{ $project->creator->name ?? 'N/A' }}</p>
                                <p><strong>Dibuat pada:</strong> {{ $project->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p><strong>Diupdate oleh:</strong> {{ $project->updater->name ?? 'N/A' }}</p>
                                <p><strong>Diupdate pada:</strong> {{ $project->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ session('previous_url', route('projects.index')) }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibant rounded-lg transition-colors">
                        Perbarui Project
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
