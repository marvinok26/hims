<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HMS') }} - Pharmacy - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-black min-h-screen">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true, fullscreen: false }">
        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'w-64' : 'w-0'"
            class="bg-[#22c6ab] text-white transition-all duration-300 ease-in-out overflow-hidden flex-shrink-0"
        >
            <div class="h-full flex flex-col">
                <!-- Logo -->
                <div class="px-6 py-4 border-b border-white/10">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#22c6ab]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xl font-semibold block">HMS</span>
                            <span class="text-xs text-white/70">Pharmacy Portal</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    <a href="{{ route('pharmacy.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pharmacy.dashboard') ? 'bg-white/10' : 'hover:bg-white/5' }} transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('pharmacy.prescriptions.pending') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pharmacy.prescriptions.*') ? 'bg-white/10' : 'hover:bg-white/5' }} transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Prescriptions</span>
                    </a>

                    <a href="{{ route('pharmacy.medicines.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pharmacy.medicines.*') ? 'bg-white/10' : 'hover:bg-white/5' }} transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        <span>Medicines</span>
                    </a>

                    <a href="{{ route('pharmacy.stock.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pharmacy.stock.*') ? 'bg-white/10' : 'hover:bg-white/5' }} transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Stock</span>
                    </a>

                    <a href="{{ route('pharmacy.audit-logs.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pharmacy.audit-logs.*') ? 'bg-white/10' : 'hover:bg-white/5' }} transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <span>Audit Logs</span>
                    </a>
                </nav>

                <!-- Help Section -->
                <div class="px-4 py-4 border-t border-white/10">
                    <div class="px-4 py-3 bg-white/5 rounded-lg">
                        <p class="text-sm font-semibold mb-2">Need Help?</p>
                        <p class="text-xs text-white/70 mb-2">+254 712 345 678</p>
                        <p class="text-xs text-white/70">support@hms.com</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 flex items-center justify-between px-6 py-3">
                <div class="flex items-center space-x-4">
                    <!-- Sidebar Toggle -->
                    <button
                        @click="sidebarOpen = !sidebarOpen"
                        class="p-2 rounded-lg hover:bg-gray-100 transition"
                        title="Toggle Sidebar"
                    >
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center space-x-2">
                    <!-- Fullscreen Toggle -->
                    <button
                        @click="fullscreen = !fullscreen; fullscreen ? document.documentElement.requestFullscreen() : document.exitFullscreen()"
                        class="p-2 rounded-lg hover:bg-gray-100 transition"
                        title="Toggle Fullscreen"
                    >
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"></path>
                        </svg>
                    </button>

                    <!-- Search -->
                    <div x-data="{ searchOpen: false }" class="relative">
                        <button
                            @click="searchOpen = !searchOpen"
                            class="p-2 rounded-lg hover:bg-gray-100 transition"
                            title="Search"
                        >
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>

                        <!-- Search Dropdown -->
                        <div
                            x-show="searchOpen"
                            @click.away="searchOpen = false"
                            x-transition
                            class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-lg border border-gray-200 p-4 z-50"
                            
                        >
                            <input
                                type="text"
                                placeholder="Search patients..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#22c6ab]"
                            >
                            <div class="mt-3 text-sm text-gray-500">
                                <p>Type to search...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div x-data="{ notifOpen: false }" class="relative">
                        <button
                            @click="notifOpen = !notifOpen"
                            class="p-2 rounded-lg hover:bg-gray-100 transition relative"
                            title="Notifications"
                        >
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-[#ef6e6e] rounded-full"></span>
                        </button>

                        <!-- Notifications Dropdown -->
                        <div
                            x-show="notifOpen"
                            @click.away="notifOpen = false"
                            x-transition
                            class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
                            
                        >
                            <div class="px-4 py-3 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-900">Notifications</h3>
                            </div>
                            <div class="max-h-96 overflow-y-auto">
                                <p class="px-4 py-8 text-sm text-gray-500 text-center">No new notifications</p>
                            </div>
                        </div>
                    </div>

                    <!-- Profile -->
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button
                            @click="profileOpen = !profileOpen"
                            class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 transition"
                            title="Profile"
                        >
                            <div class="w-8 h-8 rounded-full bg-[#22c6ab] flex items-center justify-center text-white font-semibold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </button>

                        <!-- Profile Dropdown -->
                        <div
                            x-show="profileOpen"
                            @click.away="profileOpen = false"
                            x-transition
                            class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
                            
                        >
                            <div class="px-4 py-3 border-b border-gray-200">
                                <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                            </div>
                            <div class="py-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Settings
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Header with Breadcrumbs -->
            @if(isset($pageTitle) || isset($breadcrumbs))
            <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-semibold text-gray-900">{{ $pageTitle ?? '' }}</h1>
                    @if(isset($breadcrumbs))
                        <nav class="flex items-center space-x-2 text-sm text-gray-600">
                            <a href="{{ route('pharmacy.dashboard') }}" class="hover:text-[#22c6ab]">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                            </a>
                            @foreach($breadcrumbs as $crumb)
                                <span>/</span>
                                @if($loop->last)
                                    <span class="text-gray-900 font-medium">{{ $crumb['name'] }}</span>
                                @else
                                    <a href="{{ $crumb['url'] }}" class="hover:text-[#22c6ab]">{{ $crumb['name'] }}</a>
                                @endif
                            @endforeach
                        </nav>
                    @endif
                </div>
            </div>
            @endif

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-[#22c6ab] text-white px-6 py-3">
                    <div class="flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-white hover:text-white/80">
                            &times;
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-[#ef6e6e] text-white px-6 py-3">
                    <div class="flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-white hover:text-white/80">
                            &times;
                        </button>
                    </div>
                </div>
            @endif

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        setTimeout(() => {
            document.querySelectorAll('[class*="bg-[#"]').forEach(el => {
                if (el.textContent.includes('success') || el.textContent.includes('error')) {
                    el.style.transition = 'opacity 0.3s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 300);
                }
            });
        }, 5000);
    </script>
</body>
</html>
