@extends('layouts.app')

@section('title', 'PT. Dirgantara Indonesia - Document Management System')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-gray-100">
    {{-- Header Navigation --}}
    <header class="navbar flex items-center justify-between bg-white text-black px-6 py-3 shadow">
        <div class="logo-container flex items-center">
            <a href="{{ route('welcome') }}" 
               aria-label="Home" 
               class="inline-block">
                <img src="{{ asset('assets/logo.png') }}" 
                     alt="PT Dirgantara Indonesia" 
                     class="logo mr-3">
            </a>
            <a href="{{ route('welcome') }}" aria-label="Home" class="text-lg font-bold m-0">PT. DIRGANTARA INDONESIA</a>
        </div>

        <nav class="menu">
            <a href="{{ route('login') }}" 
               class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                Login
            </a>
        </nav>
    </header>

    {{-- Hero Section --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <div class="mb-8">
                <img src="{{ asset('assets/logo.png') }}" 
                     alt="PT Dirgantara Indonesia" 
                     class="mx-auto h-32 w-auto">
            </div>
            <h1 class="text-5xl font-bold text-gray-900 mb-4">
                Document Management System
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Sistem manajemen dokumen terintegrasi untuk PT. Dirgantara Indonesia. 
                Kelola dokumen QMS, DOA, ACS, kebijakan, dan manual dengan aman dan efisien.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('login') }}" 
                   class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition-all transform hover:scale-105">
                    Get Started
                </a>
            </div>
        </div>

        {{-- Features Section --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            {{-- Feature 1 --}}
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Manajemen Dokumen</h3>
                <p class="text-gray-600">
                    Kelola dokumen QMS, DOA, ACS, kebijakan, dan manual dalam satu platform terpadu.
                </p>
            </div>

            {{-- Feature 2 --}}
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Keamanan Terjamin</h3>
                <p class="text-gray-600">
                    Sistem akses berbasis role dengan watermark otomatis untuk setiap dokumen yang diunduh.
                </p>
            </div>

            {{-- Feature 3 --}}
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tracking & Audit</h3>
                <p class="text-gray-600">
                    Lacak project, audit, dan riwayat dokumen dengan sistem monitoring terintegrasi.
                </p>
            </div>
        </div>

        {{-- System Categories --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Kategori Dokumen</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="text-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <div class="font-bold text-blue-600 mb-2">QMS</div>
                    <div class="text-xs text-gray-600">Quality Management</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <div class="font-bold text-green-600 mb-2">DOA</div>
                    <div class="text-xs text-gray-600">Design Organization</div>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <div class="font-bold text-purple-600 mb-2">ACS</div>
                    <div class="text-xs text-gray-600">Airworthiness</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <div class="font-bold text-yellow-600 mb-2">Kebijakan</div>
                    <div class="text-xs text-gray-600">Company Policy</div>
                </div>
                <div class="text-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <div class="font-bold text-red-600 mb-2">CMU</div>
                    <div class="text-xs text-gray-600">Command Media</div>
                </div>
                <div class="text-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                    <div class="font-bold text-indigo-600 mb-2">Manual</div>
                    <div class="text-xs text-gray-600">Board of Manual</div>
                </div>
            </div>
        </div>

        {{-- About Section --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-lg p-12 text-white text-center">
            <h2 class="text-3xl font-bold mb-4">Tentang PT. Dirgantara Indonesia</h2>
            <div class="max-w-3xl mx-auto">
                <p class="text-lg mb-6 opacity-90">
                    PT Dirgantara Indonesia (Persero) adalah Badan Usaha Milik Negara Indonesia yang bergerak 
                    dalam bidang industri dirgantara dan pertahanan. Perusahaan ini berkomitmen untuk menghasilkan 
                    produk berkualitas tinggi dengan standar internasional.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                    <div>
                        <h3 class="font-bold text-xl mb-2">Visi</h3>
                        <p class="opacity-90">
                            Menjadi perusahaan kedirgantaraan berkelas dunia yang mampu bersaing di pasar global.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-2">Misi</h3>
                        <p class="opacity-90">
                            Mengembangkan dan memproduksi produk dirgantara yang berkualitas tinggi untuk kepentingan 
                            nasional dan internasional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p class="mb-2">&copy; {{ date('Y') }} PT. Dirgantara Indonesia (Persero). All rights reserved.</p>
                <p class="text-sm">Document Management System v1.0</p>
            </div>
        </div>
    </footer>
</div>
@endsection
