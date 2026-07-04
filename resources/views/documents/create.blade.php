@extends('layouts.app')

@section('title', 'Tambah Dokumen - ' . $categoryInfo['name'])
@section('body_class', 'documents-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => $categoryInfo['name']])

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('sistemmanajemen') }}" class="hover:text-blue-600">Sistem Manajemen</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('documents.index', $category) }}" class="hover:text-blue-600">{{ $categoryInfo['name'] }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Tambah Dokumen</li>
            </ol>
        </nav>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Dokumen Baru</h2>

            <form action="{{ route('documents.store', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Dokumen <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               value="{{ old('title') }}"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Document Number --}}
                    <div>
                        <label for="document_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Dokumen <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="document_number" 
                               id="document_number" 
                               value="{{ old('document_number') }}"
                               required
                               placeholder="Contoh: DOC-001/2025"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('document_number') border-red-500 @enderror">
                        @error('document_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Document Type --}}
                    @if(count($documentTypes) > 0)
                    <div>
                        <label for="document_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Dokumen <span class="text-red-500">*</span>
                        </label>
                        <select name="document_type" 
                                id="document_type"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('document_type') border-red-500 @enderror">
                            <option value="">-- Pilih Jenis Dokumen --</option>
                            @foreach($documentTypes as $type)
                                <option value="{{ $type }}" {{ old('document_type') == $type ? 'selected' : '' }}>
                                    {{ $documentTypeNames[$type] ?? ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('document_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    {{-- Version --}}
                    <div>
                        <label for="version" class="block text-sm font-medium text-gray-700 mb-2">
                            Versi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="version" 
                               id="version" 
                               value="{{ old('version', '1.0') }}"
                               required
                               placeholder="Contoh: 1.0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('version') border-red-500 @enderror">
                        @error('version')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Effective Date --}}
                    <div>
                        <label for="effective_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date Issue <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="effective_date" 
                               id="effective_date" 
                               value="{{ old('effective_date') }}"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('effective_date') border-red-500 @enderror">
                        @error('effective_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Organisasi --}}
                    <div>
                        <label for="organisasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Organisasi
                        </label>
                        <input type="text" 
                               name="organisasi" 
                               id="organisasi" 
                               value="{{ old('organisasi') }}"
                               placeholder="Contoh: PT Dirgantara Indonesia"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('organisasi') border-red-500 @enderror">
                        @error('organisasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Divisi --}}
                    <div>
                        <label for="divisi" class="block text-sm font-medium text-gray-700 mb-2">
                            Divisi
                        </label>
                        <input type="text" 
                               name="divisi" 
                               id="divisi" 
                               value="{{ old('divisi') }}"
                               placeholder="Contoh: Engineering"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('divisi') border-red-500 @enderror">
                        @error('divisi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject
                        </label>
                        <input type="text" 
                               name="subject" 
                               id="subject" 
                               value="{{ old('subject') }}"
                               placeholder="Contoh: Quality Management"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('subject') border-red-500 @enderror">
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Sub Subject --}}
                    <div>
                        <label for="sub_subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Sub Subject
                        </label>
                        <input type="text" 
                               name="sub_subject" 
                               id="sub_subject" 
                               value="{{ old('sub_subject') }}"
                               placeholder="Contoh: Internal Audit"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('sub_subject') border-red-500 @enderror">
                        @error('sub_subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Content --}}
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi / Konten <span class="text-red-500">*</span>
                        </label>
                        <textarea name="content" 
                                  id="content" 
                                  rows="5"
                                  required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remark --}}
                    <div>
                        <label for="remark" class="block text-sm font-medium text-gray-700 mb-2">
                            Remark
                        </label>
                        <textarea name="remark" 
                                  id="remark" 
                                  rows="3"
                                  placeholder="Catatan tambahan (opsional)"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('remark') border-red-500 @enderror">{{ old('remark') }}</textarea>
                        @error('remark')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- File Upload --}}
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                            File Dokumen (PDF, DOC, DOCX, XLS, XLSX - Max: 10MB) <span class="text-red-500">*</span>
                        </label>
                        <input type="file" 
                               name="file" 
                               id="file" 
                               accept=".pdf,.doc,.docx,.xls,.xlsx"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('file') border-red-500 @enderror">
                        @error('file')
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
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ route('documents.index', $category) }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                        Simpan Dokumen
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
