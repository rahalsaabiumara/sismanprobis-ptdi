@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Tambah Audit - PT. Dirgantara Indonesia')
@section('body_class', 'audits-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'TAMBAH AUDIT'])

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('audits.index') }}" class="hover:text-blue-600">Manajemen Audit</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Tambah Audit</li>
            </ol>
        </nav>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Audit Baru</h2>

            <form action="{{ route('audits.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Audit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               value="{{ old('title') }}"
                               required
                               placeholder="Contoh: Audit Internal ISO 9001:2015"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  placeholder="Deskripsi lengkap tentang audit..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Type --}}
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                Tipe Audit <span class="text-red-500">*</span>
                            </label>
                            <select name="type" 
                                    id="type" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('type') border-red-500 @enderror">
                                <option value="internal" {{ old('type') === 'internal' ? 'selected' : '' }}>Internal</option>
                                <option value="external" {{ old('type') === 'external' ? 'selected' : '' }}>External</option>
                                <option value="surveillance" {{ old('type') === 'surveillance' ? 'selected' : '' }}>Surveillance</option>
                            </select>
                            @error('type')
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
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                                <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="in-progress" {{ old('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="missing" {{ old('status') === 'missing' ? 'selected' : '' }}>Missing</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Audit Date --}}
                        <div>
                            <label for="audit_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Audit <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   name="audit_date" 
                                   id="audit_date" 
                                   value="{{ old('audit_date') }}"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('audit_date') border-red-500 @enderror">
                            @error('audit_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Auditor --}}
                        <div>
                            <label for="auditor" class="block text-sm font-medium text-gray-700 mb-2">
                                Auditor
                            </label>
                            <input type="text" 
                                   name="auditor" 
                                   id="auditor" 
                                   value="{{ old('auditor') }}"
                                   placeholder="Nama auditor"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('auditor') border-red-500 @enderror">
                            @error('auditor')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Findings --}}
                    <div>
                        <label for="findings" class="block text-sm font-medium text-gray-700 mb-2">
                            Findings
                        </label>
                        <textarea name="findings" 
                                  id="findings" 
                                  rows="4"
                                  placeholder="Temuan audit (dapat diisi setelah audit selesai)..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('findings') border-red-500 @enderror">{{ old('findings') }}</textarea>
                        @error('findings')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- File Upload --}}
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                            Upload Dokumen Temuan
                        </label>
                        <input type="file" 
                               name="file" 
                               id="file" 
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('file') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">Format: PDF, Word, Excel, atau Gambar (Maks. 10MB)</p>
                        @error('file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ route('audits.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                        Simpan Audit
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
