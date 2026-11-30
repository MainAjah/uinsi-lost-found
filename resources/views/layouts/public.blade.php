<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'UINSI Lost & Found') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:400,500,600,700|figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased">
        <div class="relative flex min-h-screen flex-col overflow-x-clip">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[34rem] bg-warm-glow"></div>

            <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/70 bg-cream-100/85 backdrop-blur-md">
                <div class="page-shell">
                    <div class="flex h-[4.5rem] items-center justify-between gap-6">
                        <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-clay-600/10 text-clay-700 ring-1 ring-clay-200/70 transition group-hover:bg-clay-600/15">
                                <x-application-logo class="h-6 w-6" />
                            </span>
                            <span class="leading-tight">
                                <span class="block font-display text-[17px] font-semibold text-stone-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                                <span class="block text-[10px] font-medium uppercase tracking-[0.18em] text-stone-500">{{ __('Pusat Barang Kampus') }}</span>
                            </span>
                        </a>

                        <nav class="hidden items-center gap-1 text-sm font-medium sm:flex">
                            <a href="{{ route('home') }}"
                               class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('home') ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                                {{ __('Beranda') }}
                            </a>
                            <a href="{{ route('public.reports.index') }}"
                               class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('public.reports.*') ? 'bg-white text-clay-800 shadow-sm ring-1 ring-stone-200/70' : 'text-stone-600 hover:bg-white/70 hover:text-stone-900' }}">
                                {{ __('Daftar Laporan') }}
                            </a>
                        </nav>

                        <div class="hidden items-center gap-2 text-sm sm:flex">
                            @auth
                                <a href="{{ route('reports.index') }}" class="rounded-full px-3.5 py-2 font-medium text-stone-600 transition hover:bg-white/70 hover:text-stone-900">
                                    {{ __('Laporan Saya') }}
                                </a>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                                    {{ __('Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full px-3.5 py-2 font-medium text-stone-600 transition hover:bg-white/70 hover:text-stone-900">
                                    {{ __('Masuk') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                        {{ __('Daftar') }}
                                    </a>
                                @endif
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
                        <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Beranda') }}</a>
                        <a href="{{ route('public.reports.index') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Daftar Laporan') }}</a>
                        @auth
                            <a href="{{ route('reports.index') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Laporan Saya') }}</a>
                            <a href="{{ route('dashboard') }}" class="mt-2 flex items-center justify-center rounded-full bg-clay-600 px-4 py-2.5 font-semibold text-white">{{ __('Dashboard') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2.5 font-medium text-stone-700 hover:bg-white">{{ __('Masuk') }}</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="mt-2 flex items-center justify-center rounded-full bg-clay-600 px-4 py-2.5 font-semibold text-white">{{ __('Daftar') }}</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </header>

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="mt-20 border-t border-stone-200/70 bg-cream-50/70">
                <div class="page-shell py-12">
                    <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1.2fr]">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-clay-600/10 text-clay-700 ring-1 ring-clay-200/70">
                                    <x-application-logo class="h-5 w-5" />
                                </span>
                                <span class="font-display text-base font-semibold text-stone-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                            </div>
                            <p class="mt-4 max-w-sm text-sm leading-relaxed text-stone-600">
                                {{ __('Ruang bersama untuk melaporkan dan menemukan kembali barang yang hilang di lingkungan kampus UIN Sultan Aji Muhammad Idris Samarinda.') }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-stone-500">{{ __('Jelajahi') }}</h3>
                            <ul class="mt-4 space-y-2.5 text-sm text-stone-600">
                                <li><a href="{{ route('home') }}" class="transition hover:text-clay-700">{{ __('Beranda') }}</a></li>
                                <li><a href="{{ route('public.reports.index') }}" class="transition hover:text-clay-700">{{ __('Daftar Laporan') }}</a></li>
                                <li><a href="{{ route('public.reports.index', ['type' => 'lost']) }}" class="transition hover:text-clay-700">{{ __('Barang Hilang') }}</a></li>
                                <li><a href="{{ route('public.reports.index', ['type' => 'found']) }}" class="transition hover:text-clay-700">{{ __('Barang Ditemukan') }}</a></li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-sage-200/70 bg-sage-50/70 p-5">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-800">{{ __('Privasi Terjaga') }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-sage-900/80">
                                {{ __('Data kontak pribadi dan bukti kepemilikan dilindungi dari akses publik.') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center justify-between gap-3 border-t border-stone-200/70 pt-6 text-xs text-stone-500">
                        <span>{{ __('UINSI Lost & Found — Prototipe Akademik Kelompok 2') }}</span>
                        <span>{{ __('Dibuat dengan hati untuk kampus yang lebih peduli.') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
