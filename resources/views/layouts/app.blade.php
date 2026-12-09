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
    <body class="font-sans antialiased">
        <div class="relative min-h-screen bg-cream-100">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[30rem] bg-warm-glow-soft"></div>

            @include('layouts.partials.header')

            @isset($header)
                <header class="border-b border-stone-200/70 bg-cream-50/60">
                    <div class="page-shell py-6 sm:py-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-16">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
