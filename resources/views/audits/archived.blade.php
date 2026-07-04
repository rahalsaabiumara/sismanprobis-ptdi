@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Arsip Audit - PT. Dirgantara Indonesia')
@section('body_class', 'audits-archived-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'ARSIP AUDIT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('audits.index') }}" class="hover:text-blue-600">Manajemen Audit</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Arsip</li>
            </ol>
        </nav>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Arsip Audit</h1>
                <p class="text-sm text-gray-600 mt-1">Audit yang telah selesai</p>
            </div>
            <a href="{{ route('audits.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors">
                Kembali ke Audit Aktif
            </a>
        </div>

        {{-- Search Box --}}
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <label for="searchArchivedAudits" class="block text-sm font-medium text-gray-700 mb-2">Cari Audit</label>
            <input type="text" 
                   id="searchArchivedAudits" 
                   placeholder="Cari berdasarkan judul, tipe, atau auditor..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        {{-- Archived Audits List --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($audits->count() > 0)
                <div id="archivedAuditsContainer" class="divide-y divide-gray-200 max-h-[600px] overflow-y-auto">
                    @foreach($audits as $audit)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $audit->title }}</h3>
                                        <span class="ml-3 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Completed
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ $audit->description }}</p>
                                    
                                    <div class="flex items-center space-x-6 mt-3 text-sm text-gray-500">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $audit->audit_date->format('d/m/Y') }}
                                        </span>
                                        
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                            {{ ucfirst($audit->type) }}
                                        </span>
                                        
                                        @if($audit->auditor)
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                {{ $audit->auditor }}
                                            </span>
                                        @endif

                                        <span class="flex items-center text-gray-400">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                            </svg>
                                            Diarsipkan
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="ml-6 flex items-center space-x-3">
                                    <a href="{{ route('audits.edit', $audit) }}" 
                                       class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                        Lihat Detail
                                    </a>
                                    
                                    <form action="{{ route('audits.destroy', $audit) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus audit ini dari arsip?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            @if($audit->findings)
                                <div class="mt-4 p-3 bg-gray-50 rounded-lg border-l-4 border-green-500">
                                    <p class="text-sm font-medium text-gray-700">Findings:</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $audit->findings }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                {{-- Pagination --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $audits->links() }}
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    <p class="text-lg font-medium">Tidak ada audit yang diarsipkan</p>
                    <p class="text-sm mt-1">Belum ada audit yang diselesaikan</p>
                </div>
            @endif
        </div>
    </main>
</div>

@push('scripts')
<script>
    // Search functionality for archived audits
    document.getElementById('searchArchivedAudits').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const audits = document.querySelectorAll('#archivedAuditsContainer > div');
        
        audits.forEach(audit => {
            const text = audit.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                audit.style.display = 'block';
            } else {
                audit.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection
