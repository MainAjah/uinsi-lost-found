<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'UINSI Lost & Found') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
       <link href="https://fonts.bunny.net/css?family=fraunces:400,500,600,700|figtree:400,500,600,700|amiri:400,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased">
        <div class="relative flex min-h-screen flex-col overflow-x-clip">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[34rem] bg-warm-glow"></div>

            @include('layouts.partials.header')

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
                                <li><a href="{{ route('home') }}#laporan-terbaru" class="transition hover:text-clay-700">{{ __('Laporan Terbaru') }}</a></li>
                                <li><a href="{{ route('home') }}#laporan-terbaru" class="transition hover:text-clay-700">{{ __('Barang Ditemukan') }}</a></li>
                                <li><a href="{{ route('home') }}#laporan-terbaru" class="transition hover:text-clay-700">{{ __('Barang Hilang') }}</a></li>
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
