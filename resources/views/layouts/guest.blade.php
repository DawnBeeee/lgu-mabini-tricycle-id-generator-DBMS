<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Mabini TODA System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">

        <div class="min-h-screen flex" style="background:#f0faf3;">

            <!-- Left panel — branding -->
            <div class="hidden lg:flex lg:w-1/2 flex-col justify-between p-12"
                 style="background: linear-gradient(160deg, #1a4a2e, #2d6a4f);">

                <!-- Top: logo + name -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center"
                         style="background:rgba(255,255,255,0.15); border:1.5px solid rgba(255,255,255,0.3);">
                        <svg width="20" height="20" viewBox="0 0 32 32" fill="none">
                            <circle cx="9" cy="24" r="4" stroke="white" stroke-width="1.8"/>
                            <circle cx="25" cy="24" r="4" stroke="white" stroke-width="1.8"/>
                            <path d="M5 20 L9 10 L20 10 L26 20" stroke="white" stroke-width="1.8" stroke-linejoin="round"/>
                            <rect x="14" y="8" width="8" height="8" rx="1" stroke="white" stroke-width="1.4"/>
                        </svg>
                    </div>
                    <span class="text-white font-bold tracking-wide">Mabini TODA</span>
                </div>

                <!-- Middle: headline -->
                <div>
                    <h1 class="text-4xl font-bold text-white leading-snug mb-4">
                        Tricycle Operators<br>&amp; Drivers System
                    </h1>
                    <p class="text-white/60 text-sm leading-relaxed max-w-sm">
                        Official driver identification and registration portal of the
                        Municipality of Mabini — Local Government Unit.
                    </p>

                    <!-- Divider -->
                    <div class="mt-8 flex items-center gap-3">
                        <div class="h-px flex-1" style="background:rgba(255,255,255,0.15);"></div>
                        <span class="text-xs text-white/40 tracking-widest uppercase">LGU Mabini</span>
                        <div class="h-px flex-1" style="background:rgba(255,255,255,0.15);"></div>
                    </div>
                </div>

                <!-- Bottom: footer note -->
                <p class="text-white/30 text-xs">
                    &copy; {{ date('Y') }} Municipality of Mabini. All rights reserved.
                </p>
            </div>

            <!-- Right panel — form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12">

                <!-- Mobile logo (shown only on small screens) -->
                <div class="lg:hidden flex flex-col items-center mb-8">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center mb-3"
                         style="background:#2d6a4f;">
                        <svg width="26" height="26" viewBox="0 0 32 32" fill="none">
                            <circle cx="9" cy="24" r="4" stroke="white" stroke-width="1.8"/>
                            <circle cx="25" cy="24" r="4" stroke="white" stroke-width="1.8"/>
                            <path d="M5 20 L9 10 L20 10 L26 20" stroke="white" stroke-width="1.8" stroke-linejoin="round"/>
                            <rect x="14" y="8" width="8" height="8" rx="1" stroke="white" stroke-width="1.4"/>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 tracking-wide">Mabini TODA System</span>
                    <span class="text-xs text-gray-400 mt-1">Municipality of Mabini — LGU</span>
                </div>

                <!-- Card -->
                <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-xs text-gray-400 text-center">
                    Municipality of Mabini — Tricycle Operators &amp; Drivers Identification System
                </p>
            </div>

        </div>

    </body>
</html>