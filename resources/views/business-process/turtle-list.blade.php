@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Turtle Document - PT. Dirgantara Indonesia')
@section('body_class', 'turtle-list-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'TURTLE DOCUMENT'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Turtle Document</li>
            </ol>
        </nav>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Turtle Document
                    </h1>
                    <p class="text-gray-600 mt-2">Daftar dokumen turtle diagram untuk semua proses bisnis</p>
                </div>
            </div>
        </div>

        {{-- Search Box with AJAX --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center mb-4">
                <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       id="searchProcess" 
                       placeholder="Cari nama proses bisnis..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <span id="searchStatus" class="ml-3 text-sm text-gray-500"></span>
            </div>
            <p class="text-sm text-gray-500">Ketik untuk mencari proses bisnis secara real-time</p>
        </div>

        {{-- Process List Container --}}
        <div id="processListContainer">
            <div id="loadingIndicator" class="hidden text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="text-gray-600 mt-2">Memuat...</p>
            </div>

            <div id="processList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Process cards will be loaded here via AJAX --}}
            </div>

            <div id="noResults" class="hidden bg-white rounded-xl shadow-lg p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-600 text-lg">Tidak ada proses bisnis ditemukan</p>
                <p class="text-gray-500 text-sm mt-2">Coba kata kunci pencarian yang berbeda</p>
            </div>
        </div>

        {{-- Info Alert --}}
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mt-6">
            <div class="flex">
                <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-blue-800">
                    <p class="font-semibold">Catatan:</p>
                    <p>Proses bisnis baru hanya dapat ditambahkan melalui <a href="{{ route('business-process.flowchart') }}" class="underline font-medium">Flowchart</a>. Gunakan halaman ini untuk pencarian cepat dan akses dokumen turtle.</p>
                </div>
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('proses.bisnis') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                Kembali ke Proses Bisnis
            </a>
        </div>
    </main>
</div>

@push('scripts')
<script>
    let searchTimeout;
    const searchInput = document.getElementById('searchProcess');
    const searchStatus = document.getElementById('searchStatus');
    const processList = document.getElementById('processList');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const noResults = document.getElementById('noResults');

    // Load all processes on page load
    loadProcesses('');

    // Search with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = this.value;
        
        searchStatus.textContent = '⌛ Mencari...';
        
        searchTimeout = setTimeout(() => {
            loadProcesses(searchTerm);
        }, 500);
    });

    function loadProcesses(searchTerm) {
        loadingIndicator.classList.remove('hidden');
        processList.innerHTML = '';
        noResults.classList.add('hidden');

        fetch(`{{ route('business-process.processes') }}?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                loadingIndicator.classList.add('hidden');
                
                if (data.processes.length === 0) {
                    noResults.classList.remove('hidden');
                    searchStatus.textContent = '❌ Tidak ada hasil';
                    return;
                }

                searchStatus.textContent = `✓ ${data.processes.length} proses ditemukan`;

                data.processes.forEach(process => {
                    const card = createProcessCard(process);
                    processList.appendChild(card);
                });
            })
            .catch(error => {
                loadingIndicator.classList.add('hidden');
                searchStatus.textContent = '⚠️ Error loading';
                console.error('Error:', error);
            });
    }

    function createProcessCard(process) {
        const div = document.createElement('div');
        div.className = 'bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden';
        
        const levelColors = {
            '0': 'bg-purple-500',
            '1': 'bg-blue-500',
            '2': 'bg-green-500',
            '3': 'bg-yellow-500',
            '4': 'bg-red-500'
        };
        
        const levelColor = levelColors[process.level] || 'bg-gray-500';
        
        div.innerHTML = `
            <div class="${levelColor} p-4 text-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold opacity-90">LEVEL ${process.level}</span>
                    <span class="text-xs opacity-75">${process.category || 'Uncategorized'}</span>
                </div>
                <h3 class="font-bold text-lg">${process.name}</h3>
            </div>
            <div class="p-4">
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    ${process.description ? `<p>${process.description}</p>` : '<p class="text-gray-400 italic">Belum ada deskripsi</p>'}
                </div>
                
                <div class="flex gap-2">
                    <a href="/business-process/${process.id}/document" 
                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-3 rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Lihat
                    </a>
                    <a href="/business-process/${process.id}/document/edit" 
                       class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white text-center py-2 px-3 rounded-lg transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                </div>
            </div>
        `;
        
        return div;
    }
</script>
@endpush
@endsection
