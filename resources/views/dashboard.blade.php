@php
    $user = Auth::user();
    $displayName = $user->name;
    $userInitial = strtoupper(substr($user->name, 0, 1));
@endphp

@extends('layouts.app')

@section('title', 'Dashboard - PT. Dirgantara Indonesia')
@section('body_class', 'dashboard-body')

@section('content')
    {{-- Header Navigation --}}
    @include('partials.navbar')

    {{-- Main Dashboard Content --}}
    <main class="dashboard-main bg-gray-100 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Welcome Section --}}
            <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang, {{ $displayName }}</h1>
                <p class="text-gray-600">PT. Dirgantara Indonesia - Sistem Manajemen Dokumen & Proses Bisnis</p>
                <p class="text-sm text-gray-500 mt-2">Role: <span class="font-semibold text-blue-600">{{ ucfirst($user->role) }}{{ $user->is_doa_admin ? ' (DOA Admin)' : '' }}</span></p>
            </div>

            {{-- Top Row: Total Documents & Last Document Viewed (Inline) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {{-- Total Documents --}}
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Dokumen</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_documents'] }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Last Document Viewed --}}
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-3">
                        <div class="bg-purple-100 p-3 rounded-full mr-3">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Dokumen Terakhir Dilihat</p>
                        </div>
                    </div>
                    @if($lastDocumentView && $lastDocumentView->document)
                        <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-5 h-5 text-purple-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <h4 class="font-bold text-gray-900">{{ $lastDocumentView->document->title }}</h4>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-1">{{ $lastDocumentView->document->document_number }}</p>
                                    <p class="text-xs text-gray-500">
                                        <span class="font-semibold">Dilihat:</span> 
                                        {{ \Carbon\Carbon::parse($lastDocumentView->viewed_at)->format('d/m/Y H:i') }}
                                        <span class="text-purple-600 ml-1">({{ \Carbon\Carbon::parse($lastDocumentView->viewed_at)->diffForHumans() }})</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <p class="text-gray-500 text-sm text-center">Belum ada dokumen yang dilihat</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Audit Row --}}
            <div class="mb-6">
                {{-- Audit Mendatang with Dropdown --}}
                <div class="bg-white rounded-xl shadow-lg p-6" x-data="{ open: false }">
                    <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
                        <div class="flex items-center flex-1">
                            <div class="bg-yellow-100 p-3 rounded-full mr-3">
                                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Audit Mendatang</p>
                                <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['upcoming_audits'] }}</p>
                            </div>
                        </div>
                        <div class="ml-2">
                            <svg class="w-6 h-6 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    
                    {{-- Dropdown Content --}}
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="mt-4 pt-4 border-t border-gray-200"
                         style="display: none;">
                        @if($upcomingAudits->count() > 0)
                            <div class="overflow-x-auto">
                                <div class="flex gap-3 pb-2" style="min-width: min-content;">
                                    @foreach($upcomingAudits as $audit)
                                        <div class="flex-shrink-0 w-80 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                            <h4 class="font-semibold text-gray-900 text-sm mb-1">{{ $audit->title }}</h4>
                                            <p class="text-xs text-gray-600 mb-2">{{ $audit->description ?? 'No description' }}</p>
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-bold text-yellow-700">
                                                    {{ \Carbon\Carbon::parse($audit->audit_date)->format('d M Y') }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    {{ \Carbon\Carbon::parse($audit->audit_date)->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 text-sm text-center py-3">Tidak ada audit mendatang</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Document Distribution & Main Menu Row --}}
            {{-- Document Distribution & Main Menu Row --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {{-- Document Distribution --}}
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Distribusi Dokumen per Kategori</h2>
                    <div class="space-y-3 max-h-[500px] overflow-y-auto">
                        @php
                            $categoryNames = [
                                'kebijakan' => 'Kebijakan',
                                'cmu' => 'Command Media Umum',
                                'manual' => 'Board of Manual',
                                'qms' => 'QMS',
                                'acs' => 'ACS',
                                'doa' => 'DOA',
                                'non-aircraft' => 'Non-Aircraft'
                            ];
                            $categoryColors = [
                                'kebijakan' => 'bg-blue-500',
                                'cmu' => 'bg-green-500',
                                'manual' => 'bg-amber-500',
                                'qms' => 'bg-red-500',
                                'acs' => 'bg-purple-500',
                                'doa' => 'bg-pink-500',
                                'non-aircraft' => 'bg-teal-500'
                            ];
                            $totalDocs = array_sum($documentsByCategory);
                        @endphp
                        
                        @forelse($documentsByCategory as $category => $count)
                            @php
                                $percentage = $totalDocs > 0 ? round(($count / $totalDocs) * 100, 1) : 0;
                                $colorClass = $categoryColors[$category] ?? 'bg-gray-500';
                            @endphp
                            <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full {{ $colorClass }} mr-2"></div>
                                        <span class="font-semibold text-gray-900 text-sm">{{ $categoryNames[$category] ?? ucfirst($category) }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-base font-bold text-gray-900">{{ $count }}</span>
                                        <span class="text-xs text-gray-500 ml-1">({{ $percentage }}%)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="{{ $colorClass }} h-1.5 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Belum ada dokumen</p>
                        @endforelse
                        
                        @if($totalDocs > 0)
                            <div class="pt-3 border-t border-gray-200 mt-4">
                                <div class="flex items-center justify-between font-bold text-gray-900">
                                    <span>Total Dokumen:</span>
                                    <span class="text-xl">{{ $totalDocs }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Main Menu Cards Column --}}
                <div class="space-y-4">
                    {{-- Sistem Manajemen --}}
                    <div class="bg-white rounded-xl shadow-lg p-5 hover:shadow-xl transition-shadow">
                        <div class="flex items-center mb-3">
                            <div class="bg-blue-100 p-2.5 rounded-lg mr-3">
                                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Sistem Manajemen</h2>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Akses dokumen manajemen perusahaan berdasarkan kategori dan hak akses Anda.</p>
                        <a href="{{ route('sistemmanajemen') }}" 
                           class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-2.5 rounded-lg transition-colors">
                            Lihat Detail
                        </a>
                    </div>

                    {{-- Proses Bisnis --}}
                    <div class="bg-white rounded-xl shadow-lg p-5 hover:shadow-xl transition-shadow">
                        <div class="flex items-center mb-3">
                            <div class="bg-green-100 p-2.5 rounded-lg mr-3">
                                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Proses Bisnis</h2>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Kelola flowchart proses bisnis dan turtle diagram untuk dokumentasi proses.</p>
                        <a href="{{ route('proses.bisnis') }}" 
                           class="block w-full bg-green-600 hover:bg-green-700 text-white text-center font-semibold py-2.5 rounded-lg transition-colors">
                            Lihat Detail
                        </a>
                    </div>

                    {{-- Audit --}}
                    <div class="bg-white rounded-xl shadow-lg p-5 hover:shadow-xl transition-shadow">
                        <div class="flex items-center mb-3">
                            <div class="bg-yellow-100 p-2.5 rounded-lg mr-3">
                                <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Audit</h2>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Kelola jadwal audit, proses audit, dan dokumentasi audit perusahaan.</p>
                        <a href="{{ route('audits.index') }}" 
                           class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center font-semibold py-2.5 rounded-lg transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection