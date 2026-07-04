@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', $categoryInfo['name'] . ' - PT. Dirgantara Indonesia')
@section('body_class', 'documents-body')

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
                <li class="text-gray-900 font-semibold">{{ $categoryInfo['name'] }}</li>
            </ol>
        </nav>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $categoryInfo['name'] }}</h2>
                    <p class="text-sm text-gray-600 mt-1">Bagian: {{ $categoryInfo['section'] }}</p>
                </div>
                @if($user->canManage($category))
                    <a href="{{ route('documents.create', $category) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                        + Tambah Dokumen
                    </a>
                @endif
            </div>
            
            {{-- Search and Filter Box --}}
            <div class="mt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                    {{-- Search Input --}}
                    <div class="md:col-span-2">
                        <input type="text" 
                               name="search" 
                               id="searchInput"
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan nomor dokumen, judul, atau konten..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">
                            <span id="searchStatus">Ketik untuk mencari otomatis...</span>
                        </p>
                    </div>
                    
                    {{-- Document Type Filter --}}
                    @if(count($documentTypes) > 1)
                    <div>
                        <select name="document_type" 
                                id="documentTypeFilter"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Jenis Dokumen</option>
                            @foreach($documentTypes as $type)
                                <option value="{{ $type }}" {{ request('document_type') == $type ? 'selected' : '' }}>
                                    {{ $documentTypeNames[$type] ?? ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
                
                @if(request('search') || request('document_type'))
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600" id="searchInfo">
                            @if(request('search'))
                                Pencarian: <strong>{{ request('search') }}</strong>
                            @endif
                            @if(request('document_type'))
                                @if(request('search')) | @endif
                                Jenis: <strong>{{ $documentTypeNames[request('document_type')] ?? request('document_type') }}</strong>
                            @endif
                            (<span id="resultCount">{{ $documents->total() }}</span> dokumen ditemukan)
                        </p>
                        <a href="{{ route('documents.index', $category) }}" 
                           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors text-sm">
                            Reset
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Documents Table --}}
        <div id="documentsTableContainer" class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($documents->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nomor Dokumen
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Judul
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date Issued
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Organisasi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Revisi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($documents as $index => $doc)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $documents->firstItem() + $index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $doc->document_number ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <a href="{{ route('documents.show', [$category, $doc->id]) }}" 
                                           class="font-medium text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center group">
                                            <svg class="w-4 h-4 mr-1 text-blue-500 group-hover:text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            {{ $doc->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $doc->effective_date ? $doc->effective_date->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $doc->organisasi ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $doc->version }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $doc->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($doc->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('documents.show', [$category, $doc->id]) }}" 
                                               class="text-green-600 hover:text-green-900" title="Lihat Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            @if($doc->file_path)
                                                <a href="{{ route('documents.download', [$category, $doc->id]) }}" 
                                                   class="text-blue-600 hover:text-blue-900" title="Download">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </a>
                                            @endif
                                            
                                            @if($user->canManage($category))
                                                <a href="{{ route('documents.edit', [$category, $doc->id]) }}" 
                                                   class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('documents.destroy', [$category, $doc->id]) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $documents->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada dokumen</h3>
                    <p class="mt-1 text-sm text-gray-500">Belum ada dokumen yang tersedia di kategori ini.</p>
                    @if($user->canManage($category))
                        <div class="mt-6">
                            <a href="{{ route('documents.create', $category) }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                + Tambah Dokumen Pertama
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('sistemmanajemen') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                Kembali ke Sistem Manajemen
            </a>
        </div>
    </main>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const documentTypeFilter = document.getElementById('documentTypeFilter');
    const tableContainer = document.getElementById('documentsTableContainer');
    const searchStatus = document.getElementById('searchStatus');
    const searchInfo = document.getElementById('searchInfo');
    const resultCount = document.getElementById('resultCount');
    
    let searchTimeout = null;
    let currentRequest = null;
    
    function performSearch() {
        const searchValue = searchInput ? searchInput.value : '';
        const documentType = documentTypeFilter ? documentTypeFilter.value : '';
        
        // Update status
        if (searchStatus) {
            searchStatus.textContent = ' Mencari...';
            searchStatus.className = 'text-blue-600';
        }
        
        // Cancel previous request if still pending
        if (currentRequest) {
            currentRequest.abort();
        }
        
        // Build URL with parameters
        const url = new URL(window.location.href);
        url.searchParams.set('search', searchValue);
        url.searchParams.set('document_type', documentType);
        url.searchParams.set('ajax', '1'); // Flag for AJAX request
        
        // Create new AJAX request
        currentRequest = new XMLHttpRequest();
        currentRequest.open('GET', url.toString(), true);
        currentRequest.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        currentRequest.onload = function() {
            if (currentRequest.status >= 200 && currentRequest.status < 400) {
                // Parse response
                const parser = new DOMParser();
                const doc = parser.parseFromString(currentRequest.responseText, 'text/html');
                
                // Update table
                const newTable = doc.getElementById('documentsTableContainer');
                if (newTable && tableContainer) {
                    tableContainer.innerHTML = newTable.innerHTML;
                }
                
                // Update search info
                const newSearchInfo = doc.getElementById('searchInfo');
                if (newSearchInfo && searchInfo) {
                    searchInfo.innerHTML = newSearchInfo.innerHTML;
                }
                
                const newResultCount = doc.getElementById('resultCount');
                if (newResultCount && resultCount) {
                    resultCount.textContent = newResultCount.textContent;
                }
                
                // Update browser URL without reload
                window.history.pushState({}, '', url.toString().replace('&ajax=1', ''));
                
                // Update status
                if (searchStatus) {
                    if (searchValue || documentType) {
                        searchStatus.textContent = '✓ Hasil dimutakhirkan';
                        searchStatus.className = 'text-green-600';
                        setTimeout(() => {
                            searchStatus.textContent = 'Ketik untuk mencari otomatis...';
                            searchStatus.className = 'text-gray-500';
                        }, 2000);
                    } else {
                        searchStatus.textContent = 'Ketik untuk mencari otomatis...';
                        searchStatus.className = 'text-gray-500';
                    }
                }
            } else {
                console.error('Search failed:', currentRequest.status);
                if (searchStatus) {
                    searchStatus.textContent = '❌ Pencarian gagal';
                    searchStatus.className = 'text-red-600';
                }
            }
            currentRequest = null;
        };
        
        currentRequest.onerror = function() {
            console.error('Search error');
            if (searchStatus) {
                searchStatus.textContent = '❌ Koneksi error';
                searchStatus.className = 'text-red-600';
            }
            currentRequest = null;
        };
        
        currentRequest.send();
    }
    
    // Auto-search on input with debounce (500ms delay)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Clear previous timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Update status
            if (searchStatus) {
                searchStatus.textContent = '⌛ Menunggu...';
                searchStatus.className = 'text-gray-400';
            }
            
            // Set new timeout
            searchTimeout = setTimeout(performSearch, 500);
        });
    }
    
    // Auto-search when document type changes
    if (documentTypeFilter) {
        documentTypeFilter.addEventListener('change', performSearch);
    }
});
</script>
@endpush

@endsection
