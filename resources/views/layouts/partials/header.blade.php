@php
    $currentUser = Auth::user();
    $isAdmin = $currentUser?->isAdmin() ?? false;
    $unreadNotifications = $currentUser?->notifications()->unread()->count() ?? 0;
    $pendingReportsCount = $isAdmin
        ? \App\Models\ItemReport::query()->where('status', \App\Enums\ReportStatus::PendingReview->value)->count()
        : 0;
    $homeUrl = $isAdmin ? route('admin.dashboard') : route('home');
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/70 bg-cream-100/85 backdrop-blur-md">
    <div class="page-shell">
        <div class="flex h-[4.5rem] items-center justify-between gap-6">
            <a href="{{ $homeUrl }}" class="group flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-clay-600/10 text-clay-700 ring-1 ring-clay-200/70 transition group-hover:bg-clay-600/15">
                    <x-application-logo class="h-6 w-6" />
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-[17px] font-semibold text-stone-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.18em] text-stone-500">{{ $isAdmin ? __('Area Admin') : __('Pusat Barang Kampus') }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-medium sm:flex">
                <a href="{{ $homeUrl }}"
                   class="rounded-full px-3.5 py-2 transition {{ ($isAdmin ? request()->routeIs('admin.dashboard') : request()->routeIs('home')) ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                    {{ __('Beranda') }}
                </a>

                @if ($isAdmin)
                    <a href="{{ route('admin.reports.index') }}"
                       class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 transition {{ request()->routeIs('admin.reports.*') ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                        {{ __('Barang') }}
                        @if ($pendingReportsCount > 0)
                            <span class="inline-flex min-w-[1.4rem] items-center justify-center rounded-full bg-clay-600 px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white">
                                {{ $pendingReportsCount > 99 ? '99+' : $pendingReportsCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.history') }}"
                       class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('admin.history') ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                        {{ __('Riwayat') }}
                    </a>
                @else
                    <x-dropdown align="left" width="52" contentClasses="py-1.5 bg-white">
                        <x-slot name="trigger">
                            <button type="button"
                                    class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 transition {{ request()->routeIs('reports.*') ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                                {{ __('Laporan') }}
                                <svg class="h-3.5 w-3.5 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('reports.index')">{{ __('Barang saya') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('reports.create')">{{ __('Buat laporan') }}</x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                @endif
            </nav>

            <div class="hidden items-center gap-2 text-sm sm:flex">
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

                @auth
                    <x-dropdown align="right" width="52">
                        <x-slot name="trigger">
                            <button type="button" class="flex items-center gap-2 rounded-full border border-stone-200 bg-white/70 py-1.5 pe-3 ps-1.5 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-clay-100 text-xs font-semibold text-clay-800">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden max-w-[9rem] truncate lg:block">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="border-b border-stone-100 px-4 py-3">
                                <p class="truncate text-sm font-semibold text-stone-900">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-stone-500">{{ Auth::user()->email }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profil') }}</x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <button @click="open = ! open" type="button"
                    class="inline-flex items-center justify-center rounded-full p-2 text-stone-600 transition hover:bg-white hover:text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 sm:hidden"
                    :aria-expanded="open.toString()" aria-label="{{ __('Buka menu') }}">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.origin.top class="border-t border-stone-200/70 bg-cream-50 sm:hidden">
        <div class="page-shell space-y-1 py-4 text-sm">
            <a href="{{ $homeUrl }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Beranda') }}</a>

            @if ($isAdmin)
                <a href="{{ route('admin.reports.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">
                    <span>{{ __('Barang') }}</span>
                    @if ($pendingReportsCount > 0)
                        <span class="inline-flex min-w-[1.4rem] items-center justify-center rounded-full bg-clay-600 px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white">
                            {{ $pendingReportsCount > 99 ? '99+' : $pendingReportsCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.history') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Riwayat') }}</a>
            @else
                <p class="px-3 pb-1 pt-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-stone-400">{{ __('Laporan') }}</p>
                <a href="{{ route('reports.index') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Barang saya') }}</a>
                <a href="{{ route('reports.create') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Buat laporan') }}</a>
            @endif
            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">
                <span>{{ __('Notifikasi') }}</span>
                @if ($unreadNotifications > 0)
                    <span class="inline-flex min-w-[1.1rem] items-center justify-center rounded-full bg-clay-600 px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white">
                        {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
                    </span>
                @endif
            </a>

            @auth
                <div class="mt-3 border-t border-stone-200/70 pt-3">
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Profil') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-3 py-2.5 text-start font-medium text-stone-700 hover:bg-white">{{ __('Keluar') }}</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</header>