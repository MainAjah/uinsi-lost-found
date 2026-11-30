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
        <div class="relative flex min-h-screen flex-col bg-cream-100">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-warm-glow"></div>

            <nav class="border-b border-stone-200/70 bg-cream-100/70 backdrop-blur">
                <div class="page-shell">
                    <div class="flex h-[4.5rem] items-center justify-between">
                        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-clay-600/10 text-clay-700 ring-1 ring-clay-200/70">
                                <x-application-logo class="h-6 w-6" />
                            </span>
                            <span class="leading-tight">
                                <span class="block font-display text-[17px] font-semibold text-stone-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                                <span class="block text-[10px] font-medium uppercase tracking-[0.18em] text-stone-500">{{ __('Pusat Barang Kampus') }}</span>
                            </span>
                        </a>

                        <div class="flex items-center gap-2 text-sm">
                            <a href="{{ url('/') }}" class="rounded-full px-3.5 py-2 font-medium text-stone-600 transition hover:bg-white/70 hover:text-stone-900">
                                {{ __('Beranda') }}
                            </a>

                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                                    {{ __('Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full px-3.5 py-2 font-medium text-stone-600 transition hover:bg-white/70 hover:text-stone-900">
                                    {{ __('Masuk') }}
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                    {{ __('Daftar') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <div class="page-shell flex flex-1 items-center justify-center py-10 sm:py-14">
                <div class="grid w-full max-w-5xl items-center gap-10 lg:grid-cols-[1fr_0.95fr]">
                    <aside class="hidden lg:block">
                        <span class="eyebrow">{{ __('Selamat datang kembali') }}</span>
                        <h1 class="mt-4 text-balance font-display text-4xl leading-[1.1] tracking-tight text-stone-900">
                            {{ __('Barang yang hilang selalu punya jalan untuk kembali.') }}
                        </h1>
                        <p class="mt-5 max-w-md text-[15px] leading-relaxed text-stone-600">
                            {{ __('Masuk untuk memantau laporan, mengajukan klaim kepemilikan, dan menerima notifikasi ketika ada kecocokan barang.') }}
                        </p>

                        <ul class="mt-8 space-y-3 text-sm text-stone-700">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sage-100 text-sage-700">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                </span>
                                {{ __('Laporan diverifikasi admin sebelum tampil publik.') }}
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sage-100 text-sage-700">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                </span>
                                {{ __('Kontak dan bukti kepemilikan tetap privat.') }}
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sage-100 text-sage-700">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                </span>
                                {{ __('Rekomendasi kecocokan barang otomatis.') }}
                            </li>
                        </ul>
                    </aside>

                    <div class="card w-full p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <footer class="border-t border-stone-200/70 py-5 text-center text-xs text-stone-500">
                {{ __('UINSI Lost & Found — Prototipe Akademik Kelompok 2') }}
            </footer>
        </div>
    </body>
</html>
