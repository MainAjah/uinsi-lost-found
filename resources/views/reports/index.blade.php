<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="eyebrow">{{ __('Arsip pribadi') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Laporan Saya') }}
                </h2>
                <p class="mt-1.5 text-sm text-stone-600">
                    {{ __('Semua laporan milik Anda, termasuk yang belum disetujui.') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-primary btn-sm">
                    {{ __('Laporkan Barang Hilang') }}
                </a>
                <a href="{{ route('reports.create', ['type' => 'found']) }}" class="btn btn-secondary btn-sm">
                    {{ __('Laporkan Barang Ditemukan') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">

        @php
            $messages = [
                'report-created' => __('Laporan berhasil dikirim dan sedang menunggu review admin.'),
                'report-updated' => __('Perubahan laporan berhasil disimpan dan tetap menunggu review admin.'),
                'report-deleted' => __('Laporan berhasil dihapus dari daftar Anda.'),
            ];
        @endphp

        @if (session('status') && isset($messages[session('status')]))
            <div class="notice notice-success">
                {{ $messages[session('status')] }}
            </div>
        @endif

        @if ($reports->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Belum ada laporan') }}</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-stone-600">
                    {{ __('Buat laporan barang hilang atau barang ditemukan untuk memulai.') }}
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                    <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-primary btn-sm">
                        {{ __('Kehilangan Barang') }}
                    </a>
                    <a href="{{ route('reports.create', ['type' => 'found']) }}" class="btn btn-secondary btn-sm">
                        {{ __('Barang Ditemukan') }}
                    </a>
                </div>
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
                                             class="h-16 w-16 shrink-0 rounded-xl border border-stone-200/80 object-cover">
                                    @else
                                        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-cream-100 text-clay-300">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                            </svg>
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-report-status-badge :status="$report->status" />
                                            <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                                                {{ $report->type->label() }}
                                            </span>
                                        </div>

                                        <a href="{{ route('reports.show', $report) }}"
                                           class="mt-2 block truncate text-base font-semibold text-stone-900 transition hover:text-clay-800">
                                            {{ $report->title }}
                                        </a>

                                        <p class="mt-1 text-sm text-stone-600">
                                            {{ $report->category->name }} · {{ $report->location->name }}
                                            @if ($report->location_detail)
                                                ({{ $report->location_detail }})
                                            @endif
                                            · {{ $report->incident_date->translatedFormat('d M Y') }}
                                        </p>

                                        <p class="mt-1 text-xs text-stone-400">
                                            {{ __('Dibuat :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y H:i')]) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-secondary btn-sm">
                                        {{ __('Detail') }}
                                    </a>

                                    @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                                        <a href="{{ route('reports.edit', $report) }}" class="btn btn-secondary btn-sm">
                                            {{ __('Ubah') }}
                                        </a>

                                        <form method="POST" action="{{ route('reports.destroy', $report) }}"
                                              onsubmit="return confirm('{{ __('Hapus laporan ini? Laporan akan dihapus dari daftar Anda.') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                {{ __('Hapus') }}
                                            </button>
                                        </form>
                                    @endif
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
