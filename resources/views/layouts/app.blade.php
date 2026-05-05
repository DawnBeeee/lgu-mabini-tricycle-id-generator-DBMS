<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Mabini TODA System') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-green-100 shadow-sm">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/mabini-seal.png') }}"
                                 class="w-8 h-8 object-contain flex-shrink-0">
                            {{ $header }}
                        </div>
                        <span class="text-xs text-gray-400 font-medium tracking-wide hidden sm:block">
                            Municipality of Mabini — TODA System
                        </span>
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-gray-200 py-4 mt-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p class="text-xs text-gray-400">
                        &copy; {{ date('Y') }} Municipality of Mabini — Local Government Unit
                    </p>
                    <p class="text-xs text-gray-400">
                        Tricycle Operators &amp; Drivers Identification System
                    </p>
                </div>
            </footer>
        </div>

        {{-- Permission error toast --}}
        @if(session('permission_error'))
        <div id="permission-toast"
             class="fixed bottom-6 right-6 bg-red-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium z-50 flex items-center gap-3 max-w-sm">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/>
            </svg>
            <span>{{ session('permission_error') }}</span>
            <button onclick="document.getElementById('permission-toast').remove()" class="ml-2 opacity-70 hover:opacity-100">✕</button>
        </div>
        <script>setTimeout(() => document.getElementById('permission-toast')?.remove(), 5000)</script>
        @endif

        {{-- PIN error toast --}}
        @if(session('pin_error'))
        <div id="pin-toast"
             class="fixed bottom-6 right-6 bg-orange-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium z-50 flex items-center gap-3 max-w-sm">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/>
            </svg>
            <span>{{ session('pin_error') }}</span>
            <button onclick="document.getElementById('pin-toast').remove()" class="ml-2 opacity-70 hover:opacity-100">✕</button>
        </div>
        <script>setTimeout(() => document.getElementById('pin-toast')?.remove(), 5000)</script>
        @endif

        {{-- Success toast --}}
        @if(session('success'))
        <div id="success-toast"
             class="fixed bottom-6 right-6 bg-green-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium z-50 flex items-center gap-3 max-w-sm">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('success-toast').remove()" class="ml-2 opacity-70 hover:opacity-100">✕</button>
        </div>
        <script>setTimeout(() => document.getElementById('success-toast')?.remove(), 5000)</script>
        @endif

        {{-- PIN bypass delete modal --}}
        <div id="pin-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Delete Requires Authorization</h3>
                        <p class="text-xs text-gray-500">Enter the super admin password to proceed.</p>
                    </div>
                </div>
                <form id="pin-form" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="password" name="pin"
                           placeholder="Super admin password"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 mb-3"
                           autocomplete="off">
                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg text-sm transition">
                            Confirm Delete
                        </button>
                        <button type="button" onclick="closePinModal()"
                                class="flex-1 border border-gray-300 text-gray-600 font-semibold py-2 rounded-lg text-sm transition hover:bg-gray-50">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        function openPinModal(driverId) {
            document.getElementById('pin-form').action = '/drivers/' + driverId + '/force-delete';
            document.getElementById('pin-modal').classList.remove('hidden');
            setTimeout(() => document.querySelector('#pin-modal input[name="pin"]').focus(), 100);
        }
        function closePinModal() {
            document.getElementById('pin-modal').classList.add('hidden');
            document.querySelector('#pin-modal input[name="pin"]').value = '';
        }
        document.getElementById('pin-modal').addEventListener('click', function(e) {
            if (e.target === this) closePinModal();
        });
        </script>

    </body>
</html>