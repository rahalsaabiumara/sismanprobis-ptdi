@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Manajemen Proses Bisnis - PT. Dirgantara Indonesia')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'MANAJEMEN PROSES BISNIS'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Manajemen Proses</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Proses Bisnis</h1>
                    <p class="text-gray-600">Kelola semua proses bisnis dan dokumen terkait</p>
                </div>
            </div>
        </div>

        {{-- Search & Filter --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Proses</label>
                    <input type="text" 
                           id="searchProcess" 
                           placeholder="Cari berdasarkan nama atau deskripsi..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                    <select id="filterLevel" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="">Semua Level</option>
                        <option value="0">Level 0</option>
                        <option value="1">Level 1</option>
                        <option value="2">Level 2</option>
                        <option value="3">Level 3</option>
                        <option value="4">Level 4</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Process List --}}
        <div id="processContainer" class="space-y-4">
            <div class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                <p class="text-gray-600 mt-2">Memuat data...</p>
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('proses.bisnis') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                Kembali
            </a>
        </div>
    </main>
</div>

@push('scripts')
<script>
let allProcesses = [];
let currentFilter = { search: '', level: '' };

// Load processes on page load
document.addEventListener('DOMContentLoaded', function() {
    loadProcesses();
    
    // Search functionality
    document.getElementById('searchProcess').addEventListener('input', debounce(function(e) {
        currentFilter.search = e.target.value.toLowerCase();
        filterProcesses();
    }, 300));
    
    // Level filter
    document.getElementById('filterLevel').addEventListener('change', function(e) {
        currentFilter.level = e.target.value;
        filterProcesses();
    });
});

function loadProcesses() {
    fetch('{{ route("business-process.processes") }}')
        .then(response => response.json())
        .then(data => {
            allProcesses = data.processes || [];
            filterProcesses();
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('processContainer').innerHTML = `
                <div class="text-center py-8 text-red-600">
                    <p>Gagal memuat data proses</p>
                </div>
            `;
        });
}

function filterProcesses() {
    let filtered = allProcesses;
    
    // Filter by search
    if (currentFilter.search) {
        filtered = filtered.filter(process => 
            process.name.toLowerCase().includes(currentFilter.search) ||
            (process.description && process.description.toLowerCase().includes(currentFilter.search))
        );
    }
    
    // Filter by level
    if (currentFilter.level !== '') {
        filtered = filtered.filter(process => process.level == currentFilter.level);
    }
    
    displayProcesses(filtered);
}

function displayProcesses(processes) {
    const container = document.getElementById('processContainer');
    
    if (processes.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12 bg-white rounded-xl shadow-lg">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-600">Tidak ada proses yang ditemukan</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = processes.map(process => createProcessCard(process)).join('');
}

function createProcessCard(process) {
    const levelColors = {
        0: { bg: 'bg-purple-50', border: 'border-purple-300', text: 'text-purple-700', badge: 'bg-purple-100 text-purple-800' },
        1: { bg: 'bg-blue-50', border: 'border-blue-300', text: 'text-blue-700', badge: 'bg-blue-100 text-blue-800' },
        2: { bg: 'bg-green-50', border: 'border-green-300', text: 'text-green-700', badge: 'bg-green-100 text-green-800' },
        3: { bg: 'bg-yellow-50', border: 'border-yellow-300', text: 'text-yellow-700', badge: 'bg-yellow-100 text-yellow-800' },
        4: { bg: 'bg-red-50', border: 'border-red-300', text: 'text-red-700', badge: 'bg-red-100 text-red-800' }
    };
    
    const colors = levelColors[process.level] || levelColors[0];
    const hasDocument = process.has_document;
    
    return `
        <div class="bg-white rounded-xl shadow-lg border-l-4 ${colors.border} hover:shadow-xl transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <h3 class="text-xl font-bold ${colors.text}">${process.name}</h3>
                            <span class="ml-3 px-2 py-1 text-xs font-semibold rounded-full ${colors.badge}">
                                Level ${process.level}
                            </span>
                            ${process.department ? `
                                <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    ${process.department}
                                </span>
                            ` : ''}
                        </div>
                        <p class="text-gray-600 text-sm">${process.description || 'Tidak ada deskripsi'}</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center space-x-4">
                        ${hasDocument ? `
                            <span class="flex items-center text-sm text-green-600">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Memiliki Dokumen
                            </span>
                        ` : `
                            <span class="flex items-center text-sm text-gray-400">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Belum ada Dokumen
                            </span>
                        `}
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        ${hasDocument ? `
                            <a href="/business-process/${process.id}/document" 
                               class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm rounded-lg transition-colors">
                                Lihat Dokumen
                            </a>
                        ` : ''}
                        @if($user->isAdmin())
                        <a href="/business-process/${process.id}/document/edit" 
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors">
                            ${hasDocument ? 'Edit Dokumen' : 'Buat Dokumen'}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    `;
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>
@endpush
@endsection
