<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

    {{-- Welcome bar --}}
    <div class="rounded-xl px-6 py-5 flex items-center justify-between"
         style="background: linear-gradient(135deg, #1a4a2e, #2d6a4f);">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/mabini-seal.png') }}"
                 class="w-12 h-12 object-contain flex-shrink-0 hidden sm:block"
                 onerror="this.style.display='none'">
            <div>
                <p class="text-white/60 text-xs uppercase tracking-widest mb-1">Welcome back</p>
                <h2 class="text-white font-bold text-xl">{{ Auth::user()->name }}</h2>
                <p class="text-white/50 text-xs mt-0.5">{{ now()->format('l, F j, Y') }}</p>
            </div>
        </div>
        <div class="hidden sm:flex flex-col items-end gap-1">
            @if(Auth::user()->isSuperAdmin())
                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                      style="background:#c8a84b; color:#1a4a2e;">Super Admin</span>
            @endif
            <span class="text-white/40 text-xs">Municipality of Mabini</span>
            <span class="text-white/40 text-xs">Tricycle Operators & Drivers Office</span>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Drivers</p>
                <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:#e8f5e9;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $totalDrivers }}</p>
            <p class="text-xs text-gray-400 mt-1">Registered in the system</p>
        </div>

        <div class="bg-white rounded-xl border border-green-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-green-600">Active IDs</p>
                <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ $activeDrivers }}</p>
            <p class="text-xs text-gray-400 mt-1">Currently valid IDs</p>
        </div>

        <div class="bg-white rounded-xl border border-red-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-500">Expired IDs</p>
                <div class="w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-red-500">{{ $expiredDrivers }}</p>
            <p class="text-xs text-gray-400 mt-1">IDs past expiration date</p>
        </div>

        <div class="bg-white rounded-xl border border-yellow-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-yellow-600">Suspended</p>
                <div class="w-9 h-9 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-yellow-600">{{ $suspendedDrivers }}</p>
            <p class="text-xs text-gray-400 mt-1">Temporarily suspended</p>
        </div>

    </div>

    {{-- Quick actions --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('drivers.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                View All Drivers
            </a>
            @if(auth()->user()->hasPermission('create_drivers'))
            <a href="{{ route('drivers.create') }}"
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition shadow-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Register Driver
            </a>
            @endif
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition shadow-sm"
               style="background:#1a4a2e;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Manage Admins
            </a>
            @endif
        </div>
    </div>

    {{-- Activity Log --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-700">Recent Activity</h3>
            <span class="text-xs text-gray-400">Last 10 actions</span>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($activityLogs as $log)
            <div class="px-6 py-3 flex items-start gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                    @if(str_contains($log->action, 'deleted'))       bg-red-100 text-red-600
                    @elseif(str_contains($log->action, 'created'))   bg-green-100 text-green-600
                    @elseif(str_contains($log->action, 'updated'))   bg-yellow-100 text-yellow-600
                    @elseif(str_contains($log->action, 'printed'))   bg-blue-100 text-blue-600
                    @elseif(str_contains($log->action, 'status'))    bg-purple-100 text-purple-600
                    @else                                             bg-gray-100 text-gray-500
                    @endif">
                    @if(str_contains($log->action, 'deleted'))
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    @elseif(str_contains($log->action, 'created'))
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    @elseif(str_contains($log->action, 'printed'))
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    @elseif(str_contains($log->action, 'status'))
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-700">{{ $log->description }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <span class="font-medium text-gray-500">{{ $log->user->name ?? 'Unknown' }}</span>
                        &nbsp;·&nbsp; {{ $log->created_at->diffForHumans() }}
                        @if($log->ip_address)
                            &nbsp;·&nbsp; <span class="font-mono">{{ $log->ip_address }}</span>
                        @endif
                    </p>
                </div>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-gray-400 text-sm">
                No activity recorded yet.
            </div>
            @endforelse
        </div>
    </div>

</div>
</div>
</x-app-layout>