<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hospital Management System') }} - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black min-h-screen">
    <nav class="bg-[#22c6ab] text-white shadow-md">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('reception.index') }}" class="text-xl font-semibold">
                        HMS
                    </a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('reception.index') }}" class="px-3 py-2 rounded-md hover:bg-white/10 transition">
                            Reception
                        </a>
                        <a href="#" class="px-3 py-2 rounded-md hover:bg-white/10 transition opacity-50 cursor-not-allowed">
                            Triage
                        </a>
                        <a href="#" class="px-3 py-2 rounded-md hover:bg-white/10 transition opacity-50 cursor-not-allowed">
                            Doctor
                        </a>
                        <a href="#" class="px-3 py-2 rounded-md hover:bg-white/10 transition opacity-50 cursor-not-allowed">
                            Pharmacy
                        </a>
                        <a href="#" class="px-3 py-2 rounded-md hover:bg-white/10 transition opacity-50 cursor-not-allowed">
                            Laboratory
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Admin User</span>
                </div>
            </div>
        </div>
    </nav>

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

    <main class="py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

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
