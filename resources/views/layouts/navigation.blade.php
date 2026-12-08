@php($unreadNotifications = Auth::user()->notifications()->unread()->count())
<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/70 bg-cream-100/85 backdrop-blur-md">
    <div class="page-shell">
        <div class="flex h-[4.5rem] items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-5">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-clay-600/10 text-clay-700 ring-1 ring-clay-200/70">
                        <x-application-logo class="h-6 w-6" />
                    </span>
                    <span class="leading-tight">
                        <span class="block truncate font-display text-[15px] font-semibold text-stone-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                        <span class="block text-[10px] font-medium uppercase tracking-[0.18em] text-stone-500">{{ __('Ruang Pengguna') }}</span>
                    </span>
                </a>

                <div class="hidden items-center gap-1 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                        {{ __('Laporan Saya') }}
                    </x-nav-link>

                    @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Admin') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden shrink-0 items-center gap-2 lg:flex">
                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('notifications.*') ? 'bg-white text-clay-700 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}"
                   aria-label="{{ __('Notifikasi') }}{{ $unreadNotifications > 0 ? ' ('.$unreadNotifications.' '.__('belum dibaca').')' : '' }}"
                   title="{{ __('Notifikasi') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    @if ($unreadNotifications > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex min-w-[1.1rem] items-center justify-center rounded-full bg-clay-600 px-1 py-0.5 text-[10px] font-semibold leading-none text-white ring-2 ring-cream-100">
                            {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                        </span>
                    @endif
                </a>

                <x-dropdown align="right" width="52">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 rounded-full border border-stone-200 bg-white/70 py-1.5 pe-3 ps-1.5 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-clay-100 text-xs font-semibold text-clay-800">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-[9rem] truncate xl:block">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-stone-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-stone-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-stone-900">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-stone-500">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center gap-1 lg:hidden">
                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('notifications.*') ? 'bg-white text-clay-700 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}"
                   aria-label="{{ __('Notifikasi') }}{{ $unreadNotifications > 0 ? ' ('.$unreadNotifications.' '.__('belum dibaca').')' : '' }}"
                   title="{{ __('Notifikasi') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    @if ($unreadNotifications > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex min-w-[1.1rem] items-center justify-center rounded-full bg-clay-600 px-1 py-0.5 text-[10px] font-semibold leading-none text-white ring-2 ring-cream-100">
                            {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                        </span>
                    @endif
                </a>

                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-full p-2 text-stone-600 transition hover:bg-white hover:text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.origin.top class="border-t border-stone-200/70 bg-cream-50 lg:hidden">
        <div class="space-y-1 px-4 py-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                {{ __('Laporan Saya') }}
            </x-responsive-nav-link>

            @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                    {{ __('Admin') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t border-stone-200/70 px-4 pb-5 pt-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-clay-100 text-sm font-semibold text-clay-800">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-stone-900">{{ Auth::user()->name }}</div>
                    <div class="truncate text-xs text-stone-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
