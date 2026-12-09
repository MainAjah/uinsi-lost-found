<x-app-layout>
    <div class="page-shell space-y-6 py-8 sm:py-10">

        @if (session('status') === 'report-returned')
            <div class="notice notice-success">
                {{ __('Serah terima barang berhasil dikonfirmasi. Barang masuk ke riwayat.') }}
            </div>
        @endif

        @if ($reports->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Belum ada riwayat') }}</h3>
                <p class="mt-2 text-sm text-stone-600">
                    {{ __('Barang yang sudah diambil pemiliknya akan tercatat di sini.') }}
                </p>
            </div>
        @else
            <div class="card overflow-hidden">
                <ul class="divide-y divide-stone-100">
                    @foreach ($reports as $report)
                        <li class="p-5 transition hover:bg-cream-50/60 sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex min-w-0 flex-1 gap-4">
                                    @if ($report->photo_path)
                                        <img src="{{ asset('storage/'.$report->photo_path) }}"
                                             alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                                             class="h-20 w-20 shrink-0 rounded-xl border border-stone-200/80 object-cover">
                                    @else
                                        <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-cream-100 text-clay-300">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" /></svg>
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-report-status-badge :status="$report->status" />
                                            <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                                                {{ $report->type->label() }}
                                            </span>
                                        </div>

                                        <a href="{{ route('admin.reports.show', $report) }}"
                                           class="mt-2 block truncate text-base font-semibold text-stone-900 transition hover:text-clay-700">
                                            {{ $report->title }}
                                        </a>

                                        <p class="mt-1 text-sm text-stone-600">
                                            @if ($report->brand)
                                                {{ __('Merek: :merek', ['merek' => $report->brand]) }} ·
                                            @endif
                                            @if ($report->color)
                                                {{ __('Warna: :warna', ['warna' => $report->color]) }} ·
                                            @endif
                                            {{ $report->category->name }} · {{ $report->location->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-stone-400">
                                            {{ __('Pelapor: :nama', ['nama' => $report->user->name]) }}
                                            · {{ __('Ditemukan :tgl', ['tgl' => $report->incident_date->translatedFormat('d M Y')]) }}
                                            · {{ __('Dikembalikan :waktu', ['waktu' => $report->updated_at->translatedFormat('d M Y H:i')]) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-secondary btn-sm">
                                        {{ __('Lihat Detail') }}
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($reports->hasPages())
                <div>
                    {{ $reports->links() }}
                </div>
            @endif
        @endif

    </div>
</x-app-layout>