<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mabini TODA System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen flex flex-col" style="background:#f0faf3;">

    {{-- Navbar --}}
    <nav style="background:#1a4a2e;" class="px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/mabini-seal.png') }}"
     class="w-15 h-15 object-contain flex-shrink-0">
            <span class="text-white font-bold text-sm tracking-wide">Mabini TODA System</span>
        </div>

        @if(Route::has('login'))
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ url('/dashboard') }}"
                   class="text-sm font-medium text-white/80 hover:text-white px-4 py-1.5 rounded-lg hover:bg-white/10 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-sm font-medium text-white/80 hover:text-white px-4 py-1.5 rounded-lg hover:bg-white/10 transition">
                    Log in
                </a>
                @if(Route::has('register'))
                <a href="{{ route('register') }}"
                   class="text-sm font-semibold text-white px-4 py-1.5 rounded-lg transition"
                   style="background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3);">
                    Register
                </a>
                @endif
            @endauth
        </div>
        @endif
    </nav>

    {{-- Hero --}}
    <div class="flex-1 flex flex-col items-center justify-center px-6 py-16 text-center">

        {{-- Seal --}}
        <img src="{{ asset('images/mabini-seal.png') }}"
     class="w-40 h-40 object-contain flex-shrink-0">

        <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color:#2d6a4f;">
            Republic of the Philippines
        </p>
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-800 leading-tight mb-2">
            Municipality of Mabini
        </h1>
        <h2 class="text-xl sm:text-2xl font-semibold mb-4" style="color:#2d6a4f;">
            Tricycle Operators &amp; Drivers Identification System
        </h2>
        <p class="text-gray-500 text-sm max-w-md mb-10 leading-relaxed">
            Official digital registry for tricycle drivers and operators under the
            Local Government Unit of Mabini. Manage registrations, IDs, and QR verification
            in one place.
        </p>

        {{-- CTA --}}
        @auth
            <a href="{{ url('/dashboard') }}"
               class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition hover:opacity-90"
               style="background: linear-gradient(135deg, #1a4a2e, #40916c);">
                Go to Dashboard
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        @else
            <div class="flex items-center gap-3 flex-wrap justify-center">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition hover:opacity-90"
                   style="background: linear-gradient(135deg, #1a4a2e, #40916c);">
                    Log in to System
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                @if(Route::has('register'))
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 font-semibold px-6 py-3 rounded-xl border-2 transition hover:bg-green-50"
                   style="border-color:#2d6a4f; color:#2d6a4f;">
                    Create Account
                </a>
                @endif
            </div>
        @endauth
    </div>

    {{-- Feature cards --}}
    <div class="max-w-4xl mx-auto w-full px-6 pb-16 grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <div class="w-10 h-10 rounded-lg flex items-center justify-content-center mx-auto mb-3"
                 style="background:#d8f3dc;">
                <svg class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm mb-1">Driver Registry</h3>
            <p class="text-xs text-gray-400 leading-relaxed">Register and manage tricycle drivers with complete personal and vehicle information.</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <div class="w-10 h-10 rounded-lg flex items-center justify-content-center mx-auto mb-3"
                 style="background:#d8f3dc;">
                <svg class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm mb-1">ID Generation</h3>
            <p class="text-xs text-gray-400 leading-relaxed">Generate and print official driver ID cards with embedded QR codes for verification.</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <div class="w-10 h-10 rounded-lg flex items-center justify-content-center mx-auto mb-3"
                 style="background:#d8f3dc;">
                <svg class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800 text-sm mb-1">QR Verification</h3>
            <p class="text-xs text-gray-400 leading-relaxed">Instantly verify driver credentials by scanning their QR code anywhere, anytime.</p>
        </div>

    </div>

    {{-- Footer --}}
    <footer class="border-t border-gray-200 py-4 bg-white">
        <div class="max-w-4xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Municipality of Mabini — Local Government Unit
            </p>
            <p class="text-xs text-gray-400">
                Tricycle Operators &amp; Drivers Identification System
            </p>
        </div>
    </footer>

</body>
</html>