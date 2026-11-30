<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Ringkasan akun') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Dashboard') }}
                </h2>
            </div>
            <span class="badge bg-white text-stone-700 ring-1 ring-inset ring-stone-200/80">
                {{ Auth::user()->role->label() }}
            </span>
        </div>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">
        <div class="card overflow-hidden">
            <div class="relative bg-gradient-to-br from-cream-50 via-white to-clay-50 p-6 sm:p-8">
                <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-clay-200/40 blur-3xl"></div>

                <div class="relative flex flex-wrap items-start justify-between gap-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-600">{{ __('Selamat datang kembali') }}</p>
                        <h3 class="mt-2 font-display text-2xl tracking-tight text-stone-900 sm:text-3xl">
                            {{ __('Halo, :nama', ['nama' => Auth::user()->name]) }}
                        </h3>
                        <p class="mt-1.5 text-sm text-stone-600">{{ Auth::user()->email }}</p>
                    </div>

                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-clay-600 text-lg font-semibold text-white shadow-lg shadow-clay-900/20">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                    </span>
                </div>

                <div class="relative mt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-primary btn-sm">
                        {{ __('Laporkan Barang Hilang') }}
                    </a>
                    <a href="{{ route('reports.create', ['type' => 'found']) }}" class="btn btn-secondary btn-sm">
                        {{ __('Laporkan Barang Ditemukan') }}
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                        {{ __('Lihat Laporan Saya') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <a href="{{ route('reports.index') }}" class="card group p-5 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-clay-100 text-clay-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5.25H6.75A2.25 2.25 0 014.5 19V5.25A2.25 2.25 0 016.75 3h7.5l5.25 5.25V19a2.25 2.25 0 01-2.25 2.25z" />
                    </svg>
                </span>
                <h3 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Laporan Saya') }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">{{ __('Pantau status review dan kelola laporan yang Anda buat.') }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-clay-700 transition group-hover:gap-2">
                    {{ __('Buka') }} <span aria-hidden="true">→</span>
                </span>
            </a>

            <a href="{{ route('claims.index') }}" class="card group p-5 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <h3 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Klaim Saya') }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">{{ __('Lihat progres klaim kepemilikan barang temuan.') }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-clay-700 transition group-hover:gap-2">
                    {{ __('Buka') }} <span aria-hidden="true">→</span>
                </span>
            </a>

            <a href="{{ route('notifications.index') }}" class="card group p-5 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </span>
                <h3 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Notifikasi') }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">{{ __('Pembaruan status laporan dan klaim Anda.') }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-clay-700 transition group-hover:gap-2">
                    {{ __('Buka') }} <span aria-hidden="true">→</span>
                </span>
            </a>
        </div>

        <div class="rounded-2xl border border-sage-200/70 bg-sage-50/60 p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-semibold text-sage-900">{{ __('Tips singkat') }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-sage-900/80">
                        {{ __('Tulis ciri umum di deskripsi publik, lalu simpan detail unik di bagian privat. Cara ini membantu verifikasi klaim tanpa membocorkan informasi sensitif.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
