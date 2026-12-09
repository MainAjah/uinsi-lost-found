<x-public-layout>
    <section class="relative overflow-hidden">
        <div class="page-shell pb-12 pt-3 sm:pt-4 lg:pb-16 lg:pt-6">
<div class="grid items-start gap-14 lg:grid-cols-[1.05fr_0.95fr] lg:pt-6">
                <div>
                    <h1 class="text-balance font-display text-[2.6rem] leading-[1.05] tracking-tight text-stone-900 sm:text-5xl lg:text-[3.4rem]">
                        {{ __('Barang hilang,') }}
                        <span class="relative whitespace-nowrap text-clay-700">
                            {{ __('ketemu lagi') }}
                            <svg class="absolute -bottom-1.5 left-0 h-2.5 w-full text-clay-300" viewBox="0 0 200 10" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                <path d="M2 7.5C40 3.5 90 2 198 5.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                            </svg>
                        </span>
                        {{ __('di kampus.') }}
                    </h1>

                    <p dir="rtl" lang="ar" class="mt-10 text-left font-arabic text-x2 leading-loose text-stone-500 sm:text-2xl">
                        إِنَّ اللّٰهَ يَأْمُرُكُمْ أَنْ تُؤَدُّوا الْأَمٰنٰتِ إِلٰٓى أَهْلِهَا
                    </p>
                    <p class="mt-4 max-w-xl text-[11px] leading-relaxed text-stone-500">
                        <span class="block font-semibold">QS. An-Nisa: 58</span>
                        Sesungguhnya Allah menyuruh kamu menyampaikan amanat kepada yang berhak menerimanya.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-2.5">

    <a href="#laporan-terbaru" class="btn btn-secondary btn-sm">Lihat Barang</a>
    <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">Buat Laporan</a>
    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-2.5 text-xs text-stone-500">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            {{ __('Diverifikasi admin') }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            {{ __('Privasi terjaga') }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            {{ __('Tanpa biaya') }}
                        </span>
                    </div>
                </div>

@php
// x, y = titik TENGAH barang (persen dari area gambar), w = lebar
$heroItems = [
    ['file' => 'wallet.png', 'x' => '12%', 'y' => '43%', 'w' => '32%', 'rotate' => '-18deg', 'delay' => 500,  'float' => '6.4s', 'floatDelay' => '1.1s'],
    ['file' => 'hoodie.png', 'x' => '47%', 'y' => '21%', 'w' => '34%', 'rotate' => '0deg',   'delay' => 650,  'float' => '5.6s', 'floatDelay' => '1.3s'],
    ['file' => 'book.png',   'x' => '81%', 'y' => '22%', 'w' => '26%', 'rotate' => '30deg',  'delay' => 800,  'float' => '6.2s', 'floatDelay' => '1.5s'],
    ['file' => 'phone.png',  'x' => '88%', 'y' => '57%', 'w' => '28%', 'rotate' => '0deg',   'delay' => 950,  'float' => '5.1s', 'floatDelay' => '1.7s'],
    ['file' => 'key.png',    'x' => '44%', 'y' => '57%', 'w' => '21%', 'rotate' => '-30deg', 'delay' => 1100, 'float' => '5.9s', 'floatDelay' => '1.9s'],
];
@endphp

<div class="hero-motion relative mx-auto w-full max-w-[28rem]" aria-hidden="true">
    <div class="pointer-events-none absolute inset-8 rounded-full bg-clay-200/35 blur-3xl"></div>

    <div class="relative aspect-[7/6] w-full">

        {{-- KOTAK --}}
        <div class="absolute z-0" style="left: 54%; top: 76%; width: 58%;">
            <img src="{{ asset('image/hero/box.png') }}" alt=""
                 class="w-full drop-shadow-[0_24px_36px_rgba(68,52,39,0.22)]"
                 style="transform: translate(-50%, -50%);">
        </div>

        {{-- BARANG --}}
        @foreach ($heroItems as $item)
            <div class="absolute z-10 keluar-box"
                 style="left: {{ $item['x'] }}; top: {{ $item['y'] }}; width: {{ $item['w'] }}; animation-delay: {{ $item['delay'] }}ms;">
                <div style="transform: translate(-50%, -50%) rotate({{ $item['rotate'] }});">
                    <img src="{{ asset('image/hero/'.$item['file']) }}" alt=""
                         class="w-full animate-float drop-shadow-[0_10px_16px_rgba(68,52,39,0.28)]"
                         style="animation-duration: {{ $item['float'] }}; animation-delay: {{ $item['floatDelay'] }};">
                </div>
            </div>
        @endforeach
    </div>
</div>
            </div>
        </div>
    </section>

    <section class="page-shell">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="card-muted p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-clay-100 text-clay-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </span>
                <h2 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Cari dengan tenang') }}</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
                    {{ __('Filter berdasarkan jenis, lokasi, dan tanggal kejadian.') }}
                </p>
            </div>

            <div class="card-muted p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </span>
                <h2 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Ambil di pusat pengumpulan') }}</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
                    {{ __('Datang ke pusat pengumpulan barang dan jelaskan detail serta kronologi barang Anda.') }}
                </p>
            </div>

            <div class="card-muted p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </span>
                <h2 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Dapatkan kabar') }}</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
                    {{ __('Notifikasi status laporan dan rekomendasi kecocokan barang.') }}
                </p>
            </div>
        </div>
    </section>

    <section id="laporan-terbaru" class="page-shell py-16 sm:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="eyebrow">{{ __('Papan temuan') }}</span>
                <h2 class="section-heading mt-2">{{ __('Laporan terbaru') }}</h2>
                <p class="mt-2 text-sm text-stone-600">{{ __('Laporan yang telah disetujui admin untuk ditampilkan ke publik.') }}</p>
            </div>
        </div>

        @php($hasActiveFilters = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())

        <form method="GET" action="{{ route('home') }}#laporan-terbaru"
              class="mt-6 rounded-2xl border border-stone-200/70 bg-white/80 p-4 shadow-sm">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto] lg:items-end">
                <div>
                    <label for="home_q" class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">{{ __('Nama barang') }}</label>
                    <input id="home_q" name="q" type="text" value="{{ $filters['q'] ?? '' }}"
                           placeholder="{{ __('mis. dompet, helm') }}"
                           class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400" />
                </div>

                <div>
                    <label for="home_date" class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">{{ __('Tanggal') }}</label>
                    <input id="home_date" name="date" type="date" value="{{ $filters['date'] ?? '' }}"
                           class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400" />
                </div>

                <div>
                    <label for="home_location" class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">{{ __('Lokasi') }}</label>
                    <select id="home_location" name="location_id"
                            class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400">
                        <option value="">{{ __('Semua lokasi') }}</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="btn btn-primary btn-sm justify-center">
                        {{ __('Filter') }}
                    </button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('home') }}#laporan-terbaru"
                           class="text-xs font-semibold text-stone-500 transition hover:text-clay-700">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            @foreach ([
                ['id' => 'barang-ditemukan', 'title' => __('Barang Ditemukan'), 'reports' => $foundReports],
                ['id' => 'barang-hilang', 'title' => __('Barang Hilang'), 'reports' => $lostReports],
            ] as $board)
                <section id="{{ $board['id'] }}" class="board-frame">
                    <div class="board-cork">
                        <div class="flex items-center justify-between gap-3 px-1 pb-3">
                            <h3 class="font-display text-lg font-semibold text-amber-950">{{ $board['title'] }}</h3>
                            <span class="rounded-full bg-cream-50/80 px-2.5 py-1 text-[11px] font-semibold text-amber-900 ring-1 ring-amber-900/10">
                                {{ $board['reports']->count() }}
                            </span>
                        </div>

                        <div class="board-scroll">
                            @if ($board['reports']->isEmpty())
                                <div class="flex h-full min-h-[12rem] flex-col items-center justify-center rounded-xl border border-dashed border-amber-900/25 bg-cream-50/40 px-5 text-center">
                                    <svg class="h-7 w-7 text-amber-900/40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                    <p class="mt-3 text-sm font-semibold text-amber-950">
                                        {{ $hasActiveFilters ? __('Tidak ada laporan yang cocok') : __('Belum ada laporan') }}
                                    </p>
                                    <p class="mt-1 text-xs text-amber-900/70">
                                        {{ $hasActiveFilters ? __('Coba ubah filter atau reset pencarian.') : __('Laporan yang disetujui admin akan muncul di sini.') }}
                                    </p>
                                </div>
                            @else
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    @foreach ($board['reports'] as $report)
                                        <x-board-card :report="$report" />
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    </section>

    <section class="page-shell pb-16 sm:pb-20">
        <div class="rounded-[2rem] border border-stone-200/70 bg-white/60 p-8 shadow-soft sm:p-10">
            <div class="max-w-2xl">
                <span class="eyebrow">{{ __('Cara kerja') }}</span>
                <h2 class="section-heading mt-2">{{ __('Tiga langkah sederhana') }}</h2>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['no' => '01', 'title' => __('Laporkan'), 'body' => __('Ceritakan barang yang hilang atau temuan beserta ciri umumnya.')],
                    ['no' => '02', 'title' => __('Ditinjau admin'), 'body' => __('Admin memverifikasi laporan sebelum ditampilkan ke publik.')],
                    ['no' => '03', 'title' => __('Ambil di pusat pengumpulan'), 'body' => __('Datang ke pusat pengumpulan barang dan jelaskan detail serta kronologi barang Anda.')],
                ] as $step)
                    <div class="relative rounded-2xl border border-stone-200/60 bg-cream-50/80 p-5">
                        <span class="font-display text-3xl text-clay-300">{{ $step['no'] }}</span>
                        <h3 class="mt-2 text-sm font-semibold text-stone-900">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-600">{{ $step['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="page-shell pb-4">
        <div class="relative overflow-hidden rounded-[2rem] bg-stone-900 px-8 py-10 text-cream-50 shadow-lift sm:px-12 sm:py-12">
            <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-clay-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 left-10 h-56 w-56 rounded-full bg-sage-500/20 blur-3xl"></div>

            <div class="relative flex flex-wrap items-center justify-between gap-6">
                <div class="max-w-xl">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.22em] text-clay-300">{{ __('Mulai hari ini') }}</span>
                    <h2 class="mt-3 font-display text-2xl tracking-tight text-cream-50 sm:text-3xl">
                        {{ __('Kehilangan sesuatu? Mulai dari satu laporan.') }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-cream-200/80">
                        {{ __('Semakin banyak yang melapor, semakin besar peluang barang kembali ke pemiliknya.') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    @auth
                        <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn bg-cream-50 text-stone-900 hover:bg-white">
                            {{ __('Buat laporan') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn bg-cream-50 text-stone-900 hover:bg-white">
                            {{ __('Daftar sekarang') }}
                        </a>
                        <a href="{{ route('login') }}" class="btn border-cream-50/30 text-cream-50 hover:bg-white/10">
                            {{ __('Masuk') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
