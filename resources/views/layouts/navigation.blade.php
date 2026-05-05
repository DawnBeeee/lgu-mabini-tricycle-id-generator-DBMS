<nav x-data="{ open: false }" style="background:#1a4a2e;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center">
                <div class="shrink-0 flex items-center me-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('images/mabini-seal.png') }}"
                             class="w-9 h-9 object-contain flex-shrink-0">
                        <span class="text-white font-bold text-sm tracking-wide hidden sm:block">
                            Mabini TODA
                        </span>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:gap-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-white/70 hover:text-white hover:bg-white/10 rounded-lg px-3 py-2 text-sm font-medium transition">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('drivers.index')" :active="request()->routeIs('drivers.*')"
                        class="text-white/70 hover:text-white hover:bg-white/10 rounded-lg px-3 py-2 text-sm font-medium transition">
                        {{ __('Drivers') }}
                    </x-nav-link>
                    @if(auth()->user()->isSuperAdmin())
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')"
                        class="text-white/70 hover:text-white hover:bg-white/10 rounded-lg px-3 py-2 text-sm font-medium transition">
                        {{ __('Admin Users') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg"
                     style="background:rgba(255,255,255,0.1);">
                    <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white/80 text-sm leading-tight">{{ Auth::user()->name }}</span>
                        @if(Auth::user()->isSuperAdmin())
                            <span class="text-yellow-300 text-xs leading-tight">Super Admin</span>
                        @else
                            <span class="text-white/40 text-xs leading-tight">Admin</span>
                        @endif
                    </div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-2 py-2 rounded-lg text-white/60 hover:text-white hover:bg-white/10 focus:outline-none transition">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-white/60 hover:text-white hover:bg-white/10 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-white/80 hover:text-white hover:bg-white/10 rounded-lg">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('drivers.index')" :active="request()->routeIs('drivers.*')"
                class="text-white/80 hover:text-white hover:bg-white/10 rounded-lg">
                {{ __('Drivers') }}
            </x-responsive-nav-link>
            @if(auth()->user()->isSuperAdmin())
            <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')"
                class="text-white/80 hover:text-white hover:bg-white/10 rounded-lg">
                {{ __('Admin Users') }}
            </x-responsive-nav-link>
            @endif
        </div>
        <div class="pt-4 pb-3 border-t border-white/10 px-4">
            <div class="font-semibold text-sm text-white">{{ Auth::user()->name }}</div>
            <div class="text-xs text-white/50">{{ Auth::user()->email }}</div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white/80 hover:text-white">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-white/80 hover:text-white">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>