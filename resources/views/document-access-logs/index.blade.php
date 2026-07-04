@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Document Access Logs - PT. Dirgantara Indonesia')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'Document Access Logs'])

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('admin.users.index') }}" class="hover:text-blue-600">Admin</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Document Access Logs</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Document Access Logs</h2>
                    <p class="text-sm text-gray-600 mt-1">Monitor semua aktivitas akses dokumen</p>
                </div>
                <a href="{{ route('admin.document-logs.export', request()->query()) }}" 
                   class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                     Export CSV
                </a>
            </div>

            {{-- Filters --}}
            <div class="mt-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    <div>
                        <select name="user_id" id="userFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Semua User</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <select name="action" id="actionFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Semua Aksi</option>
                            <option value="view" {{ request('action') == 'view' ? 'selected' : '' }}>View</option>
                            <option value="download" {{ request('action') == 'download' ? 'selected' : '' }}>Download</option>
                            <option value="edit" {{ request('action') == 'edit' ? 'selected' : '' }}>Edit</option>
                        </select>
                    </div>
                    
                    <div>
                        <input type="date" name="date_from" id="dateFromFilter" value="{{ request('date_from') }}"
                               placeholder="Dari Tanggal"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div>
                        <input type="date" name="date_to" id="dateToFilter" value="{{ request('date_to') }}"
                               placeholder="Sampai Tanggal"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div class="flex space-x-2">
                        @if(request()->anyFilled(['user_id', 'action', 'date_from', 'date_to']))
                        <a href="{{ route('admin.document-logs.index') }}" 
                           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex-1 text-center">
                            Reset
                        </a>
                        @endif
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">
                    <span id="filterStatus">Filter otomatis aktif - pilih filter untuk mencari</span>
                </p>
            </div>
        </div>

        {{-- Logs Table --}}
        <div id="logsTableContainer" class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($logs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dokumen</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($logs as $log)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <div class="font-medium text-gray-900">
                                            {{ $log->created_at->format('d/m/Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $log->created_at->format('H:i:s') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-medium text-gray-900">
                                            {{ $log->user->name ?? '-' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $log->user->email ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if($log->document)
                                            <a href="{{ route('documents.show', [$log->document->category, $log->document->id]) }}" 
                                               class="text-blue-600 hover:text-blue-800 hover:underline font-medium inline-flex items-center group">
                                                <svg class="w-4 h-4 mr-1 text-blue-500 group-hover:text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                {{ Str::limit($log->document->title, 50) }}
                                            </a>
                                            @if($log->document->document_number)
                                                <div class="text-xs text-gray-500 ml-5">
                                                    {{ $log->document->document_number }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-gray-400 italic">Dokumen dihapus</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        @if($log->document)
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                                {{ $log->document->category_name }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @php
                                            $actionColors = [
                                                'view' => 'bg-green-100 text-green-800',
                                                'download' => 'bg-blue-100 text-blue-800',
                                                'edit' => 'bg-yellow-100 text-yellow-800',
                                            ];
                                            $color = $actionColors[$log->action] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                            {{ ucfirst($log->action) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->ip_address ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada log</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if(request()->anyFilled(['user_id', 'action', 'date_from', 'date_to']))
                            Tidak ada log yang sesuai dengan filter.
                        @else
                            Belum ada aktivitas akses dokumen.
                        @endif
                    </p>
                </div>
            @endif
        </div>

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
document.addEventListener('DOMContentLoaded', function() {
    const userFilter = document.getElementById('userFilter');
    const actionFilter = document.getElementById('actionFilter');
    const dateFromFilter = document.getElementById('dateFromFilter');
    const dateToFilter = document.getElementById('dateToFilter');
    const tableContainer = document.getElementById('logsTableContainer');
    const filterStatus = document.getElementById('filterStatus');
    
    let currentRequest = null;
    
    function performFilter() {
        const userId = userFilter ? userFilter.value : '';
        const action = actionFilter ? actionFilter.value : '';
        const dateFrom = dateFromFilter ? dateFromFilter.value : '';
        const dateTo = dateToFilter ? dateToFilter.value : '';
        
        // Update status
        if (filterStatus) {
            filterStatus.textContent = ' Memfilter...';
            filterStatus.className = 'text-blue-600';
        }
        
        // Cancel previous request if still pending
        if (currentRequest) {
            currentRequest.abort();
        }
        
        // Build URL with parameters
        const url = new URL('{{ route("admin.document-logs.index") }}');
        if (userId) url.searchParams.set('user_id', userId);
        if (action) url.searchParams.set('action', action);
        if (dateFrom) url.searchParams.set('date_from', dateFrom);
        if (dateTo) url.searchParams.set('date_to', dateTo);
        url.searchParams.set('ajax', '1');
        
        // Create AJAX request
        currentRequest = new XMLHttpRequest();
        currentRequest.open('GET', url.toString(), true);
        currentRequest.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        currentRequest.onload = function() {
            if (currentRequest.status >= 200 && currentRequest.status < 400) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(currentRequest.responseText, 'text/html');
                
                // Update table
                const newTable = doc.getElementById('logsTableContainer');
                if (newTable && tableContainer) {
                    tableContainer.innerHTML = newTable.innerHTML;
                }
                
                // Update browser URL
                window.history.pushState({}, '', url.toString().replace('&ajax=1', ''));
                
                // Update status
                if (filterStatus) {
                    filterStatus.textContent = '✓ Filter diterapkan';
                    filterStatus.className = 'text-green-600';
                    setTimeout(() => {
                        filterStatus.textContent = 'Filter otomatis aktif - pilih filter untuk mencari';
                        filterStatus.className = 'text-gray-500';
                    }, 2000);
                }
            }
            currentRequest = null;
        };
        
        currentRequest.onerror = function() {
            if (filterStatus) {
                filterStatus.textContent = '❌ Filter gagal';
                filterStatus.className = 'text-red-600';
            }
            currentRequest = null;
        };
        
        currentRequest.send();
    }
    
    // Auto-filter on change
    if (userFilter) userFilter.addEventListener('change', performFilter);
    if (actionFilter) actionFilter.addEventListener('change', performFilter);
    if (dateFromFilter) dateFromFilter.addEventListener('change', performFilter);
    if (dateToFilter) dateToFilter.addEventListener('change', performFilter);
});
</script>
@endpush

@endsection
