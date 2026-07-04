@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', $audit->title . ' - PT. Dirgantara Indonesia')
@section('body_class', 'audit-show-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => 'DETAIL AUDIT'])

    <main class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('audits.index') }}" class="hover:text-blue-600">Manajemen Audit</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">{{ $audit->title }}</li>
            </ol>
        </nav>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Main Content --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold mb-2">{{ $audit->title }}</h1>
                        <div class="flex items-center space-x-4 text-blue-100">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $audit->audit_date->format('d F Y') }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                {{ ucfirst($audit->type) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold
                            {{ $audit->status === 'completed' ? 'bg-green-500 text-white' : '' }}
                            {{ $audit->status === 'in-progress' ? 'bg-yellow-400 text-gray-900' : '' }}
                            {{ $audit->status === 'scheduled' ? 'bg-blue-300 text-gray-900' : '' }}
                            {{ $audit->status === 'missing' ? 'bg-red-500 text-white' : '' }}">
                            {{ $audit->status === 'in-progress' ? 'In Progress' : ucfirst($audit->status) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-6 space-y-6">
                {{-- Description --}}
                @if($audit->description)
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $audit->description }}</p>
                    </div>
                @endif

                {{-- Audit Information --}}
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Audit</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Tipe Audit</p>
                            <p class="font-semibold text-gray-900">{{ ucfirst($audit->type) }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Status</p>
                            <p class="font-semibold text-gray-900">
                                <span class="px-3 py-1 rounded-full text-xs
                                    {{ $audit->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $audit->status === 'in-progress' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $audit->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $audit->status === 'missing' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $audit->status === 'in-progress' ? 'In Progress' : ucfirst($audit->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Tanggal Audit</p>
                            <p class="font-semibold text-gray-900">{{ $audit->audit_date->format('d F Y') }}</p>
                        </div>
                        @if($audit->auditor)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-1">Auditor</p>
                                <p class="font-semibold text-gray-900">{{ $audit->auditor }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Findings --}}
                @if($audit->findings)
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Findings</h3>
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $audit->findings }}</p>
                        </div>
                    </div>
                @endif

                {{-- Uploaded File --}}
                @if($audit->hasFile())
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Dokumen Temuan</h3>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-10 h-10 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $audit->getFileName() }}</p>
                                        <p class="text-sm text-gray-500">Dokumen temuan audit</p>
                                    </div>
                                </div>
                                <a href="{{ route('audits.download', $audit) }}" 
                                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Metadata --}}
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Informasi Tambahan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Dibuat oleh</p>
                            <p class="font-medium text-gray-900">{{ $audit->creator->name ?? 'System' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Tanggal dibuat</p>
                            <p class="font-medium text-gray-900">{{ $audit->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Terakhir diperbarui</p>
                            <p class="font-medium text-gray-900">{{ $audit->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <a href="{{ route('audits.index') }}" 
                       class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                        Kembali ke Daftar Audit
                    </a>
                    
                    @if($user->isAdmin())
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('audits.edit', $audit) }}" 
                               class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                                Edit Audit
                            </a>
                            <form action="{{ route('audits.destroy', $audit) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menghapus audit ini?')"
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                                    Hapus Audit
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
