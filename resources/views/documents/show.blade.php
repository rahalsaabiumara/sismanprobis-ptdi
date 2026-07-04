@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', $document->title . ' - PT. Dirgantara Indonesia')
@section('body_class', 'document-detail-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => $categoryInfo['name']])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('sistemmanajemen') }}" class="hover:text-blue-600">Sistem Manajemen</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('documents.index', $category) }}" class="hover:text-blue-600">{{ $categoryInfo['name'] }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">{{ $document->title }}</li>
            </ol>
        </nav>

        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('documents.index', $category) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar Dokumen
            </a>
        </div>

        {{-- Document Details Card --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Header Section --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">{{ $document->title }}</h1>
                        <p class="text-blue-100">{{ $document->document_number }}</p>
                    </div>
                    <div class="flex flex-col items-end space-y-2">
                        @if($document->status === 'active')
                            <span class="px-4 py-2 bg-green-500 text-white text-sm font-semibold rounded-full">Aktif</span>
                        @else
                            <span class="px-4 py-2 bg-gray-500 text-white text-sm font-semibold rounded-full">{{ ucfirst($document->status) }}</span>
                        @endif
                        <span class="text-sm text-blue-100">Versi {{ $document->version }}</span>
                    </div>
                </div>
            </div>

            {{-- Document Information --}}
            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    {{-- Left Column --}}
                    <div class="space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Kategori</h3>
                            <p class="text-lg text-gray-900">{{ $document->category_name }}</p>
                        </div>
                        
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Seksi</h3>
                            <p class="text-lg text-gray-900">{{ $document->section_name }}</p>
                        </div>

                        @if($document->document_type)
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Tipe Dokumen</h3>
                            <p class="text-lg text-gray-900">{{ $document->document_type_name }}</p>
                        </div>
                        @endif

                        @if($document->project)
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Project</h3>
                            <p class="text-lg text-gray-900">{{ $document->project->name }}</p>
                        </div>
                        @endif
                    </div>

                    {{-- Right Column --}}
                    <div class="space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Tanggal Efektif</h3>
                            <p class="text-lg text-gray-900">{{ $document->effective_date ? $document->effective_date->format('d F Y') : '-' }}</p>
                        </div>

                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Dibuat Oleh</h3>
                            <p class="text-lg text-gray-900">{{ $document->creator->name ?? 'N/A' }}</p>
                        </div>

                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Terakhir Diperbarui</h3>
                            <p class="text-lg text-gray-900">{{ $document->updated_at->format('d F Y, H:i') }}</p>
                        </div>

                        @if($document->updater && $document->updater->id !== $document->creator->id)
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Diperbarui Oleh</h3>
                            <p class="text-lg text-gray-900">{{ $document->updater->name }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Document Content --}}
                @if($document->content)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Deskripsi</h3>
                    <div class="bg-gray-50 rounded-lg p-6 text-gray-700">
                        {!! nl2br(e($document->content)) !!}
                    </div>
                </div>
                @endif

                {{-- File Download Section --}}
                @if($document->file_path)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">File Dokumen</h3>
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="bg-blue-600 p-4 rounded-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-semibold text-gray-900">{{ basename($document->file_path) }}</p>
                                    <p class="text-sm text-gray-600">PDF Document</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('documents.view', [$category, $document]) }}" 
                                   target="_blank"
                                   class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Dokumen
                                </a>
                                <a href="{{ route('documents.download', [$category, $document]) }}" 
                                   class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Unduh
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Action Buttons for Admin/Master --}}
                @if($user->canManage($category))
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('documents.edit', [$category, $document]) }}" 
                       class="inline-flex items-center px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Dokumen
                    </a>
                    <form action="{{ route('documents.destroy', [$category, $document]) }}" 
                          method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Dokumen
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
