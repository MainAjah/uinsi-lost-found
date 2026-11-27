<x-public-layout>
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                    {{ __('UIN Sultan Aji Muhammad Idris Samarinda') }}
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                    {{ __('Pusat Laporan Barang Hilang & Ditemukan Kampus') }}
                </h1>
                <p class="mt-3 text-base text-gray-600">
                    {{ __('Cari barang yang hilang atau temuan di lingkungan kampus UINSI. Semua laporan melalui tinjauan admin dan data sensitif pelapor dijaga tetap privat.') }}
                </p>

                <form method="GET" action="{{ route('public.reports.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <input type="text"
                           name="q"
                           placeholder="{{ __('Cari nama barang, ciri umum, atau lokasi...') }}"
                           class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        {{ __('Cari Laporan') }}
                    </button>
                </form>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('public.reports.index') }}"
                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                        {{ __('Jelajahi Semua Laporan') }}
                    </a>
                    @auth
                        <a href="{{ route('reports.create', ['type' => 'lost']) }}"
                           class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-800">
                            {{ __('Laporkan Barang Hilang') }}
                        </a>
                        <a href="{{ route('reports.create', ['type' => 'found']) }}"
                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                            {{ __('Laporkan Barang Ditemukan') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ __('Laporan Terbaru') }}</h2>
                <p class="text-sm text-gray-500">{{ __('Laporan yang telah disetujui admin untuk ditampilkan ke publik.') }}</p>
            </div>
            <a href="{{ route('public.reports.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                {{ __('Lihat semua →') }}
            </a>
        </div>

        @if ($latestReports->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-10 text-center">
                <h3 class="text-base font-medium text-gray-900">{{ __('Belum ada laporan publik') }}</h3>
                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Laporan yang telah diverifikasi admin akan muncul di sini.') }}
                </p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($latestReports as $report)
                    <x-public-report-card :report="$report" />
                @endforeach
            </div>
        @endif
    </section>
</x-public-layout>
