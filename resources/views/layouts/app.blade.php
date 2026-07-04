<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Vite not running / assets not built — fall back to legacy public assets for immediate styling --}}
        <link rel="stylesheet" href="{{ asset('css/main.css') }}">
        <script src="{{ asset('js/main.js') }}" defer></script>
    @endif

    @livewireStyles

    {{-- Per-page head additions (Chart.js etc.) --}}
    @stack('head')
</head>
<body class="@yield('body_class')">

    @yield('content')

    @livewireScripts

    {{-- Vite will load resources/js/app.js which imports main.js and Alpine --}}
    @stack('scripts')
</body>
</html>
