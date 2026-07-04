@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Manajemen Audit - PT. Dirgantara Indonesia')
@section('body_class', 'audits-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => 'MANAJEMEN AUDIT'])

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
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Manajemen Audit</h1>
                    <p class="text-gray-600 mt-1">Kelola jadwal dan dokumentasi audit perusahaan</p>
                </div>
                @if($user->isAdmin())
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('audits.archived') }}" 
                           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                            Arsip Audit
                        </a>
                        <a href="{{ route('audits.create') }}" 
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            Tambah Audit
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Filter and Search --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                    <select name="status" 
                            id="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="in-progress" {{ request('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="missing" {{ request('status') === 'missing' ? 'selected' : '' }}>Missing</option>
                    </select>
                </div>
                
                <div>
                    <label for="searchAuditsPage" class="block text-sm font-medium text-gray-700 mb-2">Cari Audit</label>
                    <input type="text" 
                           id="searchAuditsPage" 
                           placeholder="Cari berdasarkan judul, tipe, atau auditor..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Audits List --}}
        @if($audits->count() > 0)
            <div id="auditsListContainer" class="space-y-4">
                @foreach($audits as $audit)
                    <a href="{{ route('audits.show', $audit) }}" class="block">
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow cursor-pointer">
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <h3 class="text-lg font-semibold text-gray-900">{{ $audit->title }}</h3>
                                            <span class="ml-3 px-3 py-1 text-xs font-semibold rounded-full
                                                {{ $audit->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $audit->status === 'in-progress' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $audit->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $audit->status === 'missing' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ $audit->status === 'in-progress' ? 'In Progress' : ucfirst($audit->status) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">{{ $audit->description }}</p>
                                        
                                        <div class="flex items-center space-x-6 text-sm text-gray-500">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $audit->audit_date->format('d F Y') }}
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                </svg>
                                                {{ ucfirst($audit->audit_type) }}
                                            </span>
                                            @if($audit->auditor)
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                {{ $audit->auditor }}
                                            </span>
                                            @endif
                                            @if($audit->hasFile())
                                            <span class="flex items-center text-blue-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                                </svg>
                                                Dokumen
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if($user->isAdmin())
                                        <div class="flex items-center space-x-2 ml-4">
                                            <a href="{{ route('audits.edit', $audit) }}" 
                                               onclick="event.stopPropagation();"
                                               class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition-colors">
                                                Edit
                                            </a>
                                            <form action="{{ route('audits.destroy', $audit) }}" method="POST" class="inline" onclick="event.stopPropagation();">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Yakin ingin menghapus audit ini?')"
                                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $audits->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Audit</h3>
                <p class="text-gray-600 mb-4">Mulai dengan menambahkan audit pertama</p>
                @if($user->isAdmin())
                    <a href="{{ route('audits.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        Tambah Audit
                    </a>
                @endif
            </div>
        @endif

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                Kembali ke Dashboard
            </a>
        </div>
    </main>
</div>

@push('scripts')
<script>
// AJAX search functionality
let searchTimeout;
const searchInput = document.getElementById('searchAuditsPage');
const statusSelect = document.getElementById('status');
const auditsContainer = document.getElementById('auditsListContainer');

function performSearch() {
    const searchTerm = searchInput.value;
    const status = statusSelect.value;
    
    // Show loading state
    auditsContainer.style.opacity = '0.5';
    
    fetch(`{{ route('audits.search') }}?search=${encodeURIComponent(searchTerm)}&status=${status}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderAudits(data.audits);
        }
    })
    .catch(error => {
        console.error('Search error:', error);
    })
    .finally(() => {
        auditsContainer.style.opacity = '1';
    });
}

function renderAudits(audits) {
    if (audits.length === 0) {
        auditsContainer.innerHTML = `
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada audit ditemukan</h3>
                <p class="text-gray-600">Coba ubah kata kunci pencarian atau filter status</p>
            </div>
        `;
        return;
    }
    
    const isAdmin = {{ $user->isAdmin() ? 'true' : 'false' }};
    
    auditsContainer.innerHTML = audits.map(audit => {
        const statusColors = {
            'completed': 'bg-green-100 text-green-800',
            'in-progress': 'bg-yellow-100 text-yellow-800',
            'scheduled': 'bg-blue-100 text-blue-800',
            'missing': 'bg-red-100 text-red-800'
        };
        
        const statusLabel = audit.status === 'in-progress' ? 'In Progress' : audit.status.charAt(0).toUpperCase() + audit.status.slice(1);
        
        const adminButtons = isAdmin ? `
            <div class="flex items-center space-x-2 ml-4" onclick="event.preventDefault(); event.stopPropagation();">
                <a href="${audit.edit_url}" 
                   class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition-colors">
                    Edit
                </a>
                <form action="${audit.delete_url}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Yakin ingin menghapus audit ini?')"
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        ` : '';
        
        return `
            <a href="${audit.show_url}" class="block">
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow cursor-pointer">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">${audit.title}</h3>
                                    <span class="ml-3 px-3 py-1 text-xs font-semibold rounded-full ${statusColors[audit.status]}">
                                        ${statusLabel}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">${audit.description || ''}</p>
                                
                                <div class="flex items-center space-x-6 text-sm text-gray-500">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        ${audit.audit_date}
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        ${audit.type.charAt(0).toUpperCase() + audit.type.slice(1)}
                                    </span>
                                    ${audit.auditor ? `
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            ${audit.auditor}
                                        </span>
                                    ` : ''}
                                </div>
                            </div>
                            ${adminButtons}
                        </div>
                    </div>
                </div>
            </a>
        `;
    }).join('');
}

// Search input with debouncing
searchInput?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performSearch, 300);
});

// Status filter change - no form submit needed with AJAX
statusSelect?.addEventListener('change', function() {
    performSearch();
});
</script>
@endpush
@endsection
