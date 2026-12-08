<x-public-layout>
    <section class="relative overflow-hidden">
        <div class="page-shell pb-16 pt-12 sm:pt-16 lg:pb-24 lg:pt-20">
            <div class="grid items-center gap-14 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-clay-200/70 bg-white/70 px-3.5 py-1.5 text-xs font-semibold text-clay-800 shadow-sm backdrop-blur">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-sage-500"></span>
                        {{ __('UIN Sultan Aji Muhammad Idris Samarinda') }}
                    </span>

                    <h1 class="mt-6 text-balance font-display text-[2.6rem] leading-[1.05] tracking-tight text-stone-900 sm:text-5xl lg:text-[3.4rem]">
                        {{ __('Barang hilang,') }}
                        <span class="relative whitespace-nowrap text-clay-700">
                            {{ __('ketemu lagi') }}
                            <svg class="absolute -bottom-1.5 left-0 h-2.5 w-full text-clay-300" viewBox="0 0 200 10" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                <path d="M2 7.5C40 3.5 90 2 198 5.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                            </svg>
                        </span>
                        {{ __('di kampus.') }}
                    </h1>

                    <p class="mt-6 max-w-xl text-[15px] leading-relaxed text-stone-600 sm:text-base">
                        {{ __('Cari barang yang hilang atau temuan di lingkungan kampus UINSI. Semua laporan melalui tinjauan admin dan data sensitif pelapor dijaga tetap privat.') }}
                    </p>

                    <form method="GET" action="{{ route('home') }}#laporan-terbaru" class="mt-8">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                            </svg>
                            <input type="text"
                                   name="q"
                                   placeholder="{{ __('Cari nama barang, ciri umum, atau lokasi...') }}"
                                   class="field mt-0 h-14 w-full rounded-full border-stone-200 bg-white/85 py-0 ps-12 pe-28 text-sm shadow-soft focus:border-clay-300 focus:ring-4 focus:ring-clay-100 sm:pe-36">
                            <button type="submit" class="btn btn-primary absolute right-1.5 top-1.5 h-11 px-4 sm:px-5">
                                {{ __('Cari') }}
                            </button>
                        </div>
                    </form>

                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                        <a href="#laporan-terbaru" class="btn btn-secondary btn-sm">
                            {{ __('Jelajahi laporan') }}
                        </a>
                        @auth
                            <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-dark btn-sm">
                                {{ __('Laporkan barang hilang') }}
                            </a>
                            <a href="{{ route('reports.create', ['type' => 'found']) }}" class="btn btn-secondary btn-sm">
                                {{ __('Laporkan temuan') }}
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-dark btn-sm">
                                {{ __('Mulai melapor') }}
                            </a>
                        @endauth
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

                <div class="relative mx-auto hidden w-full max-w-md lg:block" aria-hidden="true">
                    <div class="absolute -inset-8 rounded-[3rem] bg-clay-200/35 blur-3xl"></div>

                    <div class="relative overflow-hidden rounded-[2.25rem] border border-white/70 bg-gradient-to-br from-white/90 via-cream-50/90 to-clay-50/80 p-7 shadow-lift backdrop-blur">
                        <div class="flex items-center justify-between">
                            <span class="eyebrow">{{ __('Pusat Barang Kampus') }}</span>
                            <span class="badge bg-sage-100 text-sage-800 ring-1 ring-inset ring-sage-200/70">
                                <span class="inline-block h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                {{ __('Aktif') }}
                            </span>
                        </div>

                        <div class="relative mx-auto mt-8 flex h-56 w-56 items-center justify-center">
                            <span class="absolute inset-0 rounded-full border border-dashed border-clay-200"></span>
                            <span class="absolute inset-7 rounded-full border border-clay-200/70"></span>
                            <span class="absolute inset-14 rounded-full bg-clay-100/70"></span>
                            <span class="relative flex h-20 w-20 items-center justify-center rounded-[1.75rem] bg-clay-600 text-white shadow-lg shadow-clay-900/20">
                                <x-application-logo class="h-10 w-10" />
                            </span>

                            <span class="absolute left-0 top-8 rounded-full border border-stone-200/80 bg-white px-3 py-1.5 text-[11px] font-semibold text-clay-800 shadow-sm">{{ __('Hilang') }}</span>
                            <span class="absolute bottom-6 right-0 rounded-full border border-sage-200/80 bg-sage-50 px-3 py-1.5 text-[11px] font-semibold text-sage-800 shadow-sm">{{ __('Ditemukan') }}</span>
                            <span class="absolute -right-2 top-4 rounded-full border border-stone-200/80 bg-white px-3 py-1.5 text-[11px] font-semibold text-stone-700 shadow-sm">{{ __('Klaim aman') }}</span>
                        </div>

                        <div class="mt-7 grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl bg-white/70 px-2 py-2.5 ring-1 ring-stone-200/60">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Cari') }}</p>
                                <p class="mt-1 text-xs font-medium text-stone-800">{{ __('Cepat') }}</p>
                            </div>
                            <div class="rounded-xl bg-white/70 px-2 py-2.5 ring-1 ring-stone-200/60">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Klaim') }}</p>
                                <p class="mt-1 text-xs font-medium text-stone-800">{{ __('Privat') }}</p>
                            </div>
                            <div class="rounded-xl bg-white/70 px-2 py-2.5 ring-1 ring-stone-200/60">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Status') }}</p>
                                <p class="mt-1 text-xs font-medium text-stone-800">{{ __('Jelas') }}</p>
                            </div>
                        </div>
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
                <h2 class="mt-4 text-sm font-semibold text-stone-900">{{ __('Klaim dengan aman') }}</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
                    {{ __('Bukti kepemilikan hanya dilihat oleh admin, tidak pernah tampil publik.') }}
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

        @php($hasActiveFilters = collect($filters)->filter()->isNotEmpty())
        <form method="GET" action="{{ route('home') }}#laporan-terbaru"
              class="mt-5 rounded-2xl border border-stone-200/70 bg-white/80 p-3 shadow-sm">
            <div class="mb-2 flex items-center gap-1.5 text-xs font-semibold text-stone-700">
                <svg class="h-3.5 w-3.5 text-clay-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                </svg>
                {{ __('Saring laporan') }}
            </div>
            <div class="grid items-end gap-2 sm:grid-cols-3 lg:grid-cols-5">
                <div>
                    <label for="home_q" class="block text-[11px] font-medium text-stone-500">{{ __('Kata Kunci') }}</label>
                    <input id="home_q" name="q" type="text" value="{{ $filters['q'] ?? '' }}"
                           placeholder="{{ __('Barang / lokasi') }}"
                           class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2.5 py-1.5 text-xs text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400" />
                </div>

                <div>
                    <label for="home_type" class="block text-[11px] font-medium text-stone-500">{{ __('Jenis') }}</label>
                    <select id="home_type" name="type"
                            class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2.5 py-1.5 text-xs text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400">
                        <option value="">{{ __('Semua') }}</option>
                        @foreach (\App\Enums\ReportType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="home_location" class="block text-[11px] font-medium text-stone-500">{{ __('Lokasi') }}</label>
                    <select id="home_location" name="location_id"
                            class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2.5 py-1.5 text-xs text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400">
                        <option value="">{{ __('Semua') }}</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="home_date" class="block text-[11px] font-medium text-stone-500">{{ __('Tgl') }}</label>
                    <input id="home_date" name="date" type="date" value="{{ $filters['date'] ?? '' }}"
                           class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-2 py-1.5 text-xs text-stone-800 focus:border-clay-400 focus:outline-none focus:ring-1 focus:ring-clay-400" />
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-primary btn-sm w-full justify-center">
                        {{ __('Saring') }}
                    </button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('home') }}#laporan-terbaru"
                           class="shrink-0 text-xs font-semibold text-stone-500 hover:text-clay-700">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($latestReports->isEmpty())
            <div class="card mt-6 p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">
                    {{ $hasActiveFilters ? __('Tidak ada laporan yang cocok') : __('Belum ada laporan publik') }}
                </h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-stone-600">
                    {{ $hasActiveFilters ? __('Coba ubah kata kunci atau reset filter pencarian Anda.') : __('Laporan yang telah diverifikasi admin akan muncul di sini.') }}
                </p>
            </div>
        @else
            <p class="mt-4 text-xs text-stone-500">
                {{ __('Menampilkan :dari–:sampai dari :total laporan', [
                    'dari' => $latestReports->firstItem(),
                    'sampai' => $latestReports->lastItem(),
                    'total' => $latestReports->total(),
                ]) }}
            </p>

            <div class="mt-3 grid gap-3">
                @foreach ($latestReports as $report)
                    <x-public-report-card :report="$report" />
                @endforeach
            </div>

            @if ($latestReports->hasPages())
                <div class="mt-8">
                    {{ $latestReports->links() }}
                </div>
            @endif
        @endif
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
                    ['no' => '03', 'title' => __('Temukan kembali'), 'body' => __('Ajukan klaim dengan bukti privat, lalu sepakati serah terima.')],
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
