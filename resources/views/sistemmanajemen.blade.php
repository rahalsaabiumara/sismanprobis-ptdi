@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title','Sistem Manajemen - PT. Dirgantara Indonesia')
@section('body_class','sistem-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    {{-- Header Navigation --}}
    @include('partials.navbar', ['pageTitle' => 'SISTEM MANAJEMEN'])

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Sistem Manajemen</li>
            </ol>
        </nav>

        {{-- Welcome Section --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-6 text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">SISTEM MANAJEMEN</h1>
            <p class="text-gray-600">PT. Dirgantara Indonesia</p>
            
            {{-- Search Box --}}
            <div class="mt-6 max-w-xl mx-auto">
                <input type="text" 
                       id="searchManagement" 
                       placeholder="Cari kategori dokumen..." 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        {{-- Document Categories --}}
        <div id="categoriesContainer" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 max-h-[600px] overflow-y-auto pr-2">
            {{-- MUTU Section --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">MUTU</h3>
                </div>
                <nav class="space-y-3">
                    @if($user->canRead('doa'))
                        <a href="{{ route('documents.index', 'doa') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg text-center text-gray-700 hover:text-blue-600 font-medium transition-all">
                            DOA
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            DOA
                        </div>
                    @endif
                    
                    @if($user->canRead('qms'))
                        <a href="{{ route('documents.index', 'qms') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg text-center text-gray-700 hover:text-blue-600 font-medium transition-all">
                            QMS
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            QMS
                        </div>
                    @endif
                    
                    @if($user->canRead('acs'))
                        <a href="{{ route('documents.index', 'acs') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg text-center text-gray-700 hover:text-blue-600 font-medium transition-all">
                            ACS
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            ACS
                        </div>
                    @endif
                    
                    @if($user->canRead('non-aircraft'))
                        <a href="{{ route('documents.index', 'non-aircraft') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg text-center text-gray-700 hover:text-blue-600 font-medium transition-all">
                            NON-AIRCRAFT
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            NON-AIRCRAFT
                        </div>
                    @endif
                </nav>
            </div>
            
            {{-- MANUAL Section --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">MANUAL</h3>
                </div>
                <nav class="space-y-3">
                    @if($user->canRead('manual'))
                        <a href="{{ route('documents.index', 'manual') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-green-50 border border-gray-200 hover:border-green-300 rounded-lg text-center text-gray-700 hover:text-green-600 font-medium transition-all">
                            BOARD OF MANUAL
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            BOARD OF MANUAL
                        </div>
                    @endif
                </nav>
            </div>
            
            {{-- UMUM Section --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">UMUM</h3>
                </div>
                <nav class="space-y-3">
                    @if($user->canRead('kebijakan'))
                        <a href="{{ route('documents.index', 'kebijakan') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-purple-50 border border-gray-200 hover:border-purple-300 rounded-lg text-center text-gray-700 hover:text-purple-600 font-medium transition-all">
                            KEBIJAKAN
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            KEBIJAKAN
                        </div>
                    @endif
                    
                    @if($user->canRead('cmu'))
                        <a href="{{ route('documents.index', 'cmu') }}" 
                           class="block px-4 py-3 bg-gray-50 hover:bg-purple-50 border border-gray-200 hover:border-purple-300 rounded-lg text-center text-gray-700 hover:text-purple-600 font-medium transition-all">
                            COMMAND MEDIA UMUM
                        </a>
                    @else
                        <div class="block px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-center text-gray-400 cursor-not-allowed">
                            COMMAND MEDIA UMUM
                        </div>
                    @endif
                </nav>
            </div>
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
    // Search functionality for management system categories
    document.getElementById('searchManagement').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const categories = document.querySelectorAll('#categoriesContainer > div');
        
        categories.forEach(category => {
            const text = category.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                category.style.display = 'block';
            } else {
                category.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection
