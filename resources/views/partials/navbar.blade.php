@php
    $user = Auth::user();
@endphp

<header class="navbar flex items-center justify-between bg-white text-black px-6 py-3 shadow-md">
    <div class="logo-container flex items-center">
        <a href="{{ route('dashboard') }}" aria-label="Home" class="inline-block">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="logo mr-3">
        </a>
        <h1 class="text-lg font-bold m-0">PT. DIRGANTARA INDONESIA</h1>
    </div>
    
    <nav class="menu flex items-center space-x-4">
        {{-- Optional page title --}}
        @if(isset($pageTitle))
            <span class="font-semibold text-base text-slate-700">{{ $pageTitle }}</span>
        @endif
        
        {{-- Master Admin: Document Logs Link --}}
        @if($user->isMaster())
            <a href="{{ route('admin.document-logs.index') }}" 
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-blue-600 transition-colors"
               title="Document Access Logs">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Document Logs
            </a>
        @endif
        
        {{-- User Profile Dropdown --}}
        <div class="relative z-30" x-data="{ open: false }">
            <div @click="open = !open" 
                 class="bg-blue-700 text-white w-11 h-11 rounded-full flex justify-center items-center font-bold cursor-pointer hover:bg-blue-800 transition-colors">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute top-14 right-0 bg-white text-black rounded-lg py-2 w-48 shadow-lg z-40"
                 style="display: none;">
                <div class="px-4 py-3 border-b border-gray-200">
                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ ucfirst($user->role) }}{{ $user->is_doa_admin ? ' (DOA Admin)' : '' }}</p>
                </div>
                @if($user->isMaster())
                    <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Manage Users
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 transition-colors">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Edit Profile
                </a>
                <a href="{{ route('logout') }}"
                   class="block px-4 py-2 hover:bg-gray-100 transition-colors text-red-600"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    LOG OUT
                </a>
            </div>
        </div>
    </nav>
</header>

{{-- Hidden Logout Form --}}
<form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>
