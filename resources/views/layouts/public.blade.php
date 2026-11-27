<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'UINSI Lost & Found') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100">
        <div class="min-h-screen flex flex-col">
            <nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <div class="flex items-center gap-8">
                            <a href="{{ route('home') }}" class="flex items-center gap-2">
                                <x-application-logo class="h-8 w-8 fill-current text-indigo-600" />
                                <span class="font-semibold text-gray-900">{{ config('app.name', 'UINSI Lost & Found') }}</span>
                            </a>

                            <div class="hidden sm:flex sm:items-center sm:gap-6 text-sm font-medium">
                                <a href="{{ route('home') }}"
                                   class="{{ request()->routeIs('home') ? 'text-indigo-700' : 'text-gray-600 hover:text-gray-900' }}">
                                    {{ __('Beranda') }}
                                </a>
                                <a href="{{ route('public.reports.index') }}"
                                   class="{{ request()->routeIs('public.reports.*') ? 'text-indigo-700' : 'text-gray-600 hover:text-gray-900' }}">
                                    {{ __('Daftar Laporan') }}
                                </a>
                            </div>
                        </div>

                        <div class="hidden sm:flex sm:items-center sm:gap-3 text-sm">
                            @auth
                                <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Laporan Saya') }}
                                </a>
                                <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-3.5 py-2 font-medium text-white hover:bg-indigo-700">
                                    {{ __('Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Masuk') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3.5 py-2 font-medium text-white hover:bg-indigo-700">
                                        {{ __('Daftar') }}
                                    </a>
                                @endif
                            @endauth
                        </div>

                        <div class="flex items-center sm:hidden">
                            <button @click="open = ! open" type="button" class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200 bg-white">
                    <div class="space-y-1 px-4 py-3 text-sm">
                        <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-indigo-700">{{ __('Beranda') }}</a>
                        <a href="{{ route('public.reports.index') }}" class="block py-2 text-gray-700 hover:text-indigo-700">{{ __('Daftar Laporan') }}</a>
                        @auth
                            <a href="{{ route('reports.index') }}" class="block py-2 text-gray-700 hover:text-indigo-700">{{ __('Laporan Saya') }}</a>
                            <a href="{{ route('dashboard') }}" class="block py-2 font-medium text-indigo-700">{{ __('Dashboard') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-indigo-700">{{ __('Masuk') }}</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block py-2 font-medium text-indigo-700">{{ __('Daftar') }}</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </nav>

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-xs text-gray-500 flex flex-wrap items-center justify-between gap-2">
                    <span>{{ __('UINSI Lost & Found — Prototipe Akademik Kelompok 2') }}</span>
                    <span>{{ __('Data kontak pribadi dan bukti kepemilikan dilindungi dari akses publik.') }}</span>
                </div>
            </footer>
        </div>
    </body>
</html>
