<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col bg-gray-100">

            {{-- Navigasi publik: tampil juga di halaman login/registrasi --}}
            <nav class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <a href="{{ url('/') }}" class="flex items-center gap-2">
                            <x-application-logo class="h-8 w-8 fill-current text-gray-600" />
                            <span class="font-semibold text-gray-800">{{ config('app.name', 'Laravel') }}</span>
                        </a>

                        <div class="flex items-center gap-4 text-sm">
                            <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-900">
                                {{ __('Beranda') }}
                            </a>

                            @auth
                                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Masuk') }}
                                </a>
                                <a href="{{ route('register') }}" class="rounded-md bg-gray-800 px-3 py-2 font-medium text-white hover:bg-gray-700">
                                    {{ __('Daftar') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <div class="flex-1 flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
