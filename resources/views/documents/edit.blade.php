@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Edit ' . $document->title . ' - PT. Dirgantara Indonesia')
@section('body_class', 'document-edit-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => $categoryInfo['name']])

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('sistemmanajemen') }}" class="hover:text-blue-600">Sistem Manajemen</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('documents.index', $category) }}" class="hover:text-blue-600">{{ $categoryInfo['name'] }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('documents.show', [$category, $document]) }}" class="hover:text-blue-600">{{ $document->title }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Edit</li>
            </ol>
        </nav>

        <div class="mb-6">
            @php
                $referer = url()->previous();
                $showUrl = route('documents.show', [$category, $document]);
                $indexUrl = route('documents.index', $category);
                
                // If coming from show page, go back to show page
                // Otherwise go back to index page
                $backUrl = (strpos($referer, '/documents/' . $category . '/' . $document->id) !== false && strpos($referer, '/edit') === false) 
                    ? $showUrl 
                    : $indexUrl;
                    
                $backText = (strpos($referer, '/documents/' . $category . '/' . $document->id) !== false && strpos($referer, '/edit') === false)
                    ? 'Kembali ke Detail Dokumen'
                    : 'Kembali ke Daftar Dokumen';
            @endphp
            <a href="{{ $backUrl }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                {{ $backText }}
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-8 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Edit Dokumen</h1>
                        <p class="text-yellow-100">{{ $document->title }}</p>
                    </div>
                    <div class="flex flex-col items-end space-y-2">
                        <span class="px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-semibold rounded-full">{{ $document->document_number }}</span>
                        <span class="text-sm text-yellow-100">Versi {{ $document->version }}</span>
                    </div>
                </div>
            </div>

            <div class="px-8 py-6">
                <form action="{{ route('documents.update', [$category, $document->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-6">
                            <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Judul Dokumen <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title', $document->title) }}" required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('title') border-red-500 @enderror">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="document_number" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Nomor Dokumen <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="document_number" id="document_number" value="{{ old('document_number', $document->document_number) }}" required placeholder="Contoh: DOC-001/2025"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('document_number') border-red-500 @enderror">
                                @error('document_number')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @if(count($documentTypes) > 0)
                            <div>
                                <label for="document_type" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Jenis Dokumen <span class="text-red-500">*</span>
                                </label>
                                <select name="document_type" id="document_type" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('document_type') border-red-500 @enderror">
                                    <option value="">-- Pilih Jenis Dokumen --</option>
                                    @foreach($documentTypes as $type)
                                        <option value="{{ $type }}" {{ old('document_type', $document->document_type) == $type ? 'selected' : '' }}>
                                            {{ $documentTypeNames[$type] ?? ucfirst($type) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('document_type')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            @endif

                            <div>
                                <label for="version" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Versi <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="version" id="version" value="{{ old('version', $document->version) }}" required placeholder="Contoh: 1.0"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('version') border-red-500 @enderror">
                                @error('version')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('status') border-red-500 @enderror">
                                    <option value="active" {{ old('status', $document->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $document->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label for="effective_date" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Date Issue <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="effective_date" id="effective_date" value="{{ old('effective_date', $document->effective_date ? $document->effective_date->format('Y-m-d') : '') }}" required
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('effective_date') border-red-500 @enderror">
                                @error('effective_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="organisasi" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Organisasi
                                </label>
                                <input type="text" name="organisasi" id="organisasi" value="{{ old('organisasi', $document->organisasi) }}" placeholder="Contoh: PT Dirgantara Indonesia"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('organisasi') border-red-500 @enderror">
                                @error('organisasi')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="divisi" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Divisi
                                </label>
                                <input type="text" name="divisi" id="divisi" value="{{ old('divisi', $document->divisi) }}" placeholder="Contoh: Engineering"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('divisi') border-red-500 @enderror">
                                @error('divisi')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Subject
                                </label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject', $document->subject) }}" placeholder="Contoh: Quality Management"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('subject') border-red-500 @enderror">
                                @error('subject')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="sub_subject" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Sub Subject
                                </label>
                                <input type="text" name="sub_subject" id="sub_subject" value="{{ old('sub_subject', $document->sub_subject) }}" placeholder="Contoh: Internal Audit"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('sub_subject') border-red-500 @enderror">
                                @error('sub_subject')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @if($document->file_path)
                            <div class="border-2 border-blue-300 bg-blue-50 rounded-lg p-4">
                                <h3 class="text-sm font-semibold text-gray-700 uppercase mb-2">File Saat Ini</h3>
                                <div class="flex items-center space-x-3">
                                    <div class="bg-blue-600 p-3 rounded-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">{{ basename($document->file_path) }}</p>
                                        <a href="{{ route('documents.download', [$category, $document->id]) }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">
                                            Download file saat ini
                                        </a>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 mt-3 italic">Upload file baru di bawah untuk mengganti</p>
                            </div>
                            @endif

                            <div>
                                <label for="file" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                    Upload File Baru @if(!$document->file_path)<span class="text-red-500">*</span>@endif
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-yellow-500 transition-colors">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                           class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100 @error('file') border-red-500 @enderror">
                                    <p class="mt-2 text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX - Maksimal 10MB</p>
                                </div>
                                @error('file')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="border-2 border-gray-200 bg-gray-50 rounded-lg p-4">
                                <h3 class="text-sm font-semibold text-gray-700 uppercase mb-3">Metadata</h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Dibuat oleh:</span>
                                        <span class="font-medium text-gray-900">{{ $document->creator->name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Tanggal dibuat:</span>
                                        <span class="font-medium text-gray-900">{{ $document->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if($document->updater && $document->updater->id !== $document->creator->id)
                                    <div class="flex justify-between border-t pt-2">
                                        <span class="text-gray-600">Terakhir diupdate:</span>
                                        <span class="font-medium text-gray-900">{{ $document->updater->name }}</span>
                                    </div>
                                    @endif
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Waktu update:</span>
                                        <span class="font-medium text-gray-900">{{ $document->updated_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 space-y-6">
                        <div>
                            <label for="content" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                Deskripsi / Konten <span class="text-red-500">*</span>
                            </label>
                            <textarea name="content" id="content" rows="6" required placeholder="Masukkan deskripsi atau konten dokumen..."
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('content') border-red-500 @enderror">{{ old('content', $document->content) }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="remark" class="block text-sm font-semibold text-gray-700 uppercase mb-2">
                                Remark
                            </label>
                            <textarea name="remark" id="remark" rows="3" placeholder="Catatan tambahan (opsional)"
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-colors @error('remark') border-red-500 @enderror">{{ old('remark', $document->remark) }}</textarea>
                            @error('remark')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t-2 border-gray-200 mt-8">
                        @php
                            $referer = url()->previous();
                            $showUrl = route('documents.show', [$category, $document]);
                            $indexUrl = route('documents.index', $category);
                            
                            // If coming from show page, go back to show page
                            // Otherwise go back to index page
                            $backUrl = (strpos($referer, '/documents/' . $category . '/' . $document->id) !== false && strpos($referer, '/edit') === false) 
                                ? $showUrl 
                                : $indexUrl;
                        @endphp
                        <a href="{{ $backUrl }}" class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-700 hover:to-orange-700 text-white font-semibold rounded-lg shadow-lg transition-all transform hover:scale-105">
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
