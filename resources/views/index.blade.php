@extends('layouts.app')

@section('title', 'PT. Dirgantara Indonesia')
@section('body_class', '')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')

    <!-- Navbar -->
    <header class="navbar flex items-center justify-between bg-white text-black px-6 py-3">
        <div class="logo-container flex items-center">
            <a href="{{ session()->has('user') ? route('dashboard') : route('login') }}" aria-label="Home" class="inline-block">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="logo mr-3">
            </a>
            <h1 class="text-lg font-bold m-0">PT. DIRGANTARA INDONESIA</h1>
        </div>
        <nav class="menu flex items-center space-x-4">
            <a href="#login" class="hover:underline">Login</a>
            <a href="#visi" class="hover:underline">Visi & Misi</a>
            <a href="#latar" class="hover:underline">Latar Belakang</a>
            <a href="#summary" class="hover:underline">Summary</a>
            <a href="#kontak" class="hover:underline">Kontak</a>
        </nav>
    </header>

    <!-- LOGIN SECTION -->
    <section id="login" class="py-12">
        <div class="max-w-md mx-auto bg-slate-800/90 rounded-xl p-6 shadow-lg">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo PT. Dirgantara Indonesia" class="mb-3 mx-auto block w-40">
            <h2 class="mb-1 text-white text-xl font-semibold">PT. DIRGANTARA INDONESIA</h2>
            <h5 class="mb-4 text-slate-200">Login Dashboard</h5>

            @if (session('error'))
                <p class="text-red-400">{{ session('error') }}</p>
            @endif

            @if (session('success'))
                <p class="text-green-400">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="space-y-3 mt-2">
                @csrf
                <div>
                    <input type="text" name="username" class="w-full border border-slate-200 rounded px-3 py-2 text-slate-900" placeholder="Username" required value="{{ old('username') }}">
                </div>
                <div>
                    <input type="password" name="password" class="w-full border border-slate-200 rounded px-3 py-2 text-slate-900" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">LOGIN</button>
            </form>
        </div>
    </section>

    <!-- VISI & MISI -->
    <section id="visi" class="py-12 bg-gradient-to-r from-sky-800 via-slate-900 to-slate-800">
        <div class="max-w-5xl mx-auto animate-on-scroll px-4">
            <div class="mx-auto text-center max-w-3xl">
                <h2 class="mt-5 text-white text-2xl font-semibold">VISI</h2>
                <ul class="text-left mt-3 list-disc list-inside text-slate-100">
                    <li>Menjadi pemimpin pasar pesawat Turboprop kelas menengah dan ringan serta menjadi acuan dari perusahaan Dirgantara di wilayah Asia Pasifik dengan mengoptimalkan kompetensi industri dan komersial terbaik.</li>
                </ul>
                <h2 class="mt-8 text-white text-2xl font-semibold">MISI</h2>
                <ul class="text-left mt-3 list-disc list-inside text-slate-100">
                    <li>Sebagai pusat kompetensi dalam industri kedirgantaraan dan misi militer serta untuk aplikasi non-aerospace yang relevan.</li>
                    <li>Sebagai pemain kunci di industri global yang memiliki aliansi strategis dengan industri kedirgantaraan kelas dunia lainnya.</li>
                    <li>Memberikan produk dan jasa yang kompetitif dalam hal kualitas dan biaya.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- LATAR BELAKANG -->
    <section id="latar" class="py-12 bg-slate-100">
        <div class="max-w-5xl mx-auto animate-on-scroll px-4">
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">SISTEM MANAJEMEN</h2>
                    <p class="mt-2 text-slate-700">
                        Sistem manajemen di Dirgantara Indonesia adalah kerangka kerja terstruktur yang mengatur proses, prosedur, dan sumber daya untuk mengelola operasi penerbangan dan antariksa secara efektif, aman, dan sesuai standar guna mencapai tujuan organisasi di bidang dirgantara.
                    </p>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">PROSES BISNIS</h2>
                    <p class="mt-2 text-slate-700">
                        Proses bisnis di Dirgantara Indonesia adalah rangkaian kegiatan atau langkah-langkah yang terstruktur dan saling terkait dalam industri penerbangan dan antariksa untuk menghasilkan produk atau layanan yang memenuhi standar keselamatan, kualitas, dan efisiensi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SUMMARY / CHART -->
    <section id="summary" class="py-12">
        <div class="max-w-5xl mx-auto animate-on-scroll px-4">
            <div class="grid md:grid-cols-2 gap-6 text-center">
                <div class="mb-5">
                    <h3 class="text-lg font-semibold">SISTEM MANAJEMEN</h3>
                    <div wire:ignore>
                        <canvas id="pyramidChart" height="250"></canvas>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">PROSES BISNIS</h3>
                    <div wire:ignore>
                        <canvas id="pieChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="kontak" class="footer py-8">
        <div class="max-w-5xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-6 text-center md:text-left">
                <div class="footer-col mb-4">
                    <h3 class="font-semibold">MEDIA SOSIAL</h3>
                    <p>🌐 Facebook | Instagram | YouTube</p>
                </div>
                <div class="footer-col mb-4">
                    <h3 class="font-semibold">INFO KONTAK</h3>
                    <p>Jalan Pajajaran No. 154 Bandung 40174, Indonesia</p>
                    <p>Email: marketing-ptdi@indonesian-aerospace.com</p>
                </div>
                <div class="footer-col">
                    <h3 class="font-semibold">TAUTAN</h3>
                    <ul>
                        <li><a href="#" class="underline">Whistle Blowing System</a></li>
                        <li><a href="#" class="underline">Keterbukaan Informasi Publik</a></li>
                        <li><a href="#" class="underline">E-Procurement</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    {{-- Bootstrap JS removed - using Vite/Alpine for interactions now --}}

@endsection
