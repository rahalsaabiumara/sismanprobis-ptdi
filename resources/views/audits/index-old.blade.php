@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Manajemen Audit - PT. Dirgantara Indonesia')
@section('body_class', 'audits-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'MANAJEMEN AUDIT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Manajemen Audit</li>
            </ol>
        </nav>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Manajemen Audit</h1>
            <div class="flex items-center space-x-3">
                @if($user->isAdmin())
                    <a href="{{ route('audits.archived') }}" 
                       class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition-colors">
                        📁 Arsip Audit
                    </a>
                    <a href="{{ route('audits.create') }}" 
                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                        + Tambah Audit
                    </a>
                @endif
            </div>
        </div>

        {{-- Filter and Search --}}
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <form method="GET" action="{{ route('audits.index') }}" class="flex items-center">
                    <div class="flex-1">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Filter Status</label>
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                onchange="this.form.submit()">
                            <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                            <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="in-progress" {{ request('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                </form>
                
                <div>
                    <label for="searchAuditsPage" class="block text-sm font-medium text-gray-700 mb-1">Cari Audit</label>
                    <input type="text" 
                           id="searchAuditsPage" 
                           placeholder="Cari berdasarkan judul, tipe, atau auditor..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Audits List --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($audits->count() > 0)
                <div id="auditsListContainer" class="divide-y divide-gray-200 max-h-[600px] overflow-y-auto">
                    @foreach($audits as $audit)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $audit->title }}</h3>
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
                                    </div>
                                </div>
                                
                                <div class="ml-6 flex items-center space-x-3">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        {{ $audit->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($audit->status === 'in-progress' ? 'bg-blue-100 text-blue-800' : 
                                           'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($audit->status) }}
                                    </span>
                                    
                                    @if($user->isAdmin())
                                        <a href="{{ route('audits.edit', $audit) }}" 
                                           class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('audits.destroy', $audit) }}" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus audit ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            
                            @if($audit->findings)
                                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <p class="text-lg font-medium">Tidak ada audit</p>
                    <p class="text-sm mt-1">Belum ada audit yang dijadwalkan</p>
                </div>
            @endif
        </div>
    </main>
</div>

@push('scripts')
<script>
    // Search functionality for audits
    document.getElementById('searchAuditsPage').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const audits = document.querySelectorAll('#auditsListContainer > div');
        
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
