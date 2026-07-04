@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Edit Audit - PT. Dirgantara Indonesia')
@section('body_class', 'audits-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'EDIT AUDIT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('audits.index') }}" class="hover:text-blue-600">Manajemen Audit</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('audits.show', $audit) }}" class="hover:text-blue-600">{{ $audit->title }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Edit</li>
            </ol>
        </nav>

        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('audits.show', $audit) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Detail Audit
            </a>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Gradient Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Edit Audit</h1>
                        <p class="text-blue-100">{{ $audit->title }}</p>
                    </div>
                    <div class="flex flex-col items-end space-y-2">
                        <span class="px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-semibold rounded-full">
                            {{ ucfirst($audit->type) }}
                        </span>
                        <span class="text-sm text-blue-100">{{ $audit->audit_date->format('d F Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Form Content --}}
            <div class="px-8 py-6">
                <form action="{{ route('audits.update', $audit) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Left Column --}}
                        <div class="space-y-6">
                            {{-- Title --}}
                            <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Judul Audit <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       value="{{ old('title', $audit->title) }}"
                                       required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('title') border-red-500 @enderror">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Type --}}
                            <div>
                                <label for="type" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Tipe Audit <span class="text-red-500">*</span>
                                </label>
                                <select name="type" 
                                        id="type" 
                                        required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('type') border-red-500 @enderror">
                                    <option value="internal" {{ old('type', $audit->type) === 'internal' ? 'selected' : '' }}>Internal</option>
                                    <option value="external" {{ old('type', $audit->type) === 'external' ? 'selected' : '' }}>External</option>
                                    <option value="surveillance" {{ old('type', $audit->type) === 'surveillance' ? 'selected' : '' }}>Surveillance</option>
                                </select>
                                @error('type')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Audit Date --}}
                            <div>
                                <label for="audit_date" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Tanggal Audit <span class="text-red-500">*</span>
                                </label>
                                <input type="date" 
                                       name="audit_date" 
                                       id="audit_date" 
                                       value="{{ old('audit_date', $audit->audit_date->format('Y-m-d')) }}"
                                       required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('audit_date') border-red-500 @enderror">
                                @error('audit_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Right Column --}}
                        <div class="space-y-6">
                            {{-- Status --}}
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" 
                                        id="status" 
                                        required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('status') border-red-500 @enderror">
                                    <option value="scheduled" {{ old('status', $audit->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="in-progress" {{ old('status', $audit->status) === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status', $audit->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="missing" {{ old('status', $audit->status) === 'missing' ? 'selected' : '' }}>Missing</option>
                                </select>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Auditor --}}
                            <div>
                                <label for="auditor" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Auditor
                                </label>
                                <input type="text" 
                                       name="auditor" 
                                       id="auditor" 
                                       value="{{ old('auditor', $audit->auditor) }}"
                                       placeholder="Nama auditor atau tim"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('auditor') border-red-500 @enderror">
                                @error('auditor')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Full Width Fields --}}
                    <div class="mt-6 space-y-6">
                        {{-- Description --}}
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                Deskripsi
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3"
                                      placeholder="Deskripsi singkat tentang audit..."
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('description') border-red-500 @enderror">{{ old('description', $audit->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Findings --}}
                        <div>
                            <label for="findings" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                Temuan Audit
                            </label>
                            <textarea name="findings" 
                                      id="findings" 
                                      rows="5"
                                      placeholder="Masukkan temuan dan rekomendasi audit..."
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('findings') border-red-500 @enderror">{{ old('findings', $audit->findings) }}</textarea>
                            @error('findings')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Current File Display --}}
                        @if($audit->hasFile())
                            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center">
                                        <svg class="w-10 h-10 text-blue-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <div>
                                            <p class="font-semibold text-gray-900 text-lg">{{ $audit->getFileName() }}</p>
                                            <p class="text-sm text-gray-600 mt-1">Dokumen saat ini</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <a href="{{ route('audits.download', $audit) }}" 
                                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                            Download
                                        </a>
                                        <label class="flex items-center cursor-pointer px-4 py-2 bg-red-100 hover:bg-red-200 rounded-lg transition-colors">
                                            <input type="checkbox" name="remove_file" value="1" class="mr-2 rounded border-gray-300">
                                            <span class="text-sm text-red-700 font-medium">Hapus File</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- File Upload --}}
                        <div>
                            <label for="file" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                {{ $audit->hasFile() ? 'Upload Dokumen Baru (Opsional)' : 'Upload Dokumen Temuan' }}
                            </label>
                            <input type="file" 
                                   name="file" 
                                   id="file" 
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('file') border-red-500 @enderror">
                            <p class="mt-2 text-sm text-gray-500">Format: PDF, Word, Excel, atau Gambar (Maksimal 10MB)</p>
                            @error('file')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Required Fields Notice --}}
                    <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-yellow-800">Catatan Penting</p>
                                <p class="text-sm text-yellow-700 mt-1">Field yang ditandai dengan <span class="text-red-500">*</span> wajib diisi.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('audits.show', $audit) }}" 
                           class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors shadow-sm">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors shadow-sm flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
