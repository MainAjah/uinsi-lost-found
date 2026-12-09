<x-app-layout>
    <div class="page-shell space-y-6 py-8 sm:py-10">

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Semua Barang') }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl tracking-tight text-stone-900">{{ $allReportsCount }}</p>
                <a href="{{ route('admin.reports.index') }}" class="link mt-1 inline-flex text-xs">{{ __('Lihat semua barang') }} →</a>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Riwayat Barang Dikembalikan') }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl tracking-tight text-stone-900">{{ $returnedReportsCount }}</p>
                <a href="{{ route('admin.history') }}" class="link mt-1 inline-flex text-xs">{{ __('Lihat riwayat') }} →</a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[0.9fr_1.4fr]">
            <div class="card p-6">
                <h3 class="text-sm font-semibold text-stone-900">{{ __('Keterangan Penting') }}</h3>
                <ul class="mt-4 space-y-4 text-sm text-stone-600">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                        <span>
                            <span class="font-medium text-stone-800">{{ __('Batas penyimpanan 4 bulan') }}</span>
                            <span class="block text-xs leading-relaxed text-stone-500">
                                {{ __('Barang temuan yang tidak diambil selama 4 bulan sejak tanggal ditemukan akan terhapus otomatis dari sistem.') }}
                            </span>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full bg-sage-500"></span>
                        <span>
                            <span class="font-medium text-stone-800">{{ __('Verifikasi pengambil barang') }}</span>
                            <span class="block text-xs leading-relaxed text-stone-500">
                                {{ __('Sebelum menyerahkan barang, pastikan pengambil benar-benar pemilik yang sah, misalnya dengan mencocokkan identitas dan ciri barang.') }}
                            </span>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-stone-900">{{ __('Antrean Laporan Menunggu Review') }}</h3>
                    <a href="{{ route('admin.reports.index', ['status' => 'pending_review']) }}" class="link text-xs">{{ __('Lihat semua') }}</a>
                </div>

                @if ($pendingReports->isEmpty())
                    <div class="p-10 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-sage-50 text-sage-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </span>
                        <h4 class="mt-3 text-sm font-semibold text-stone-900">{{ __('Tidak ada laporan menunggu review') }}</h4>
                        <p class="mt-1 text-sm text-stone-500">
                            {{ __('Semua laporan yang masuk sudah ditinjau.') }}
                        </p>
                    </div>
                @else
                    <ul class="divide-y divide-stone-100">
                        @foreach ($pendingReports as $report)
                            <li class="flex flex-wrap items-center justify-between gap-4 p-5 transition hover:bg-cream-50/60">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-report-status-badge :status="$report->status" />
                                        <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                                            {{ $report->type->label() }}
                                        </span>
                                    </div>
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="mt-1.5 block truncate text-sm font-semibold text-stone-900 transition hover:text-clay-700">
                                        {{ $report->title }}
                                    </a>
                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $report->user->name }} · {{ $report->category->name }} · {{ $report->location->name }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-secondary btn-sm">
                                    {{ __('Tinjau') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>