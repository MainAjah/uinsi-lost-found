<x-app-layout>
    <div class="page-shell space-y-6 py-8 sm:py-10">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Area admin') }}</span>
                <h1 class="mt-1 font-display text-2xl tracking-tight text-stone-900">{{ __('Kelola Barang') }}</h1>
                <p class="mt-1.5 text-sm text-stone-600">
                    {{ __('Semua laporan barang, termasuk yang belum disetujui. Buka detail untuk melihat warna, merek, dan foto barang.') }}
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke dashboard admin') }}
            </a>
        </div>

        @php
            $messages = [
                'report-deleted' => __('Barang berhasil dihapus dari daftar.'),
                'report-approved' => __('Laporan disetujui dan sekarang berstatus Dipublikasikan.'),
                'report-rejected' => __('Laporan ditolak dengan alasan yang telah dicatat.'),
                'report-returned' => __('Serah terima barang berhasil dikonfirmasi.'),
            ];

            $tabs = [
                'all' => __('Semua'),
                'pending_review' => __('Menunggu Review'),
                'published' => __('Dipublikasikan'),
                'returned' => __('Dikembalikan'),
                'rejected' => __('Ditolak'),
                'overdue' => __('Lewat 4 Bulan'),
            ];
        @endphp

        @if (session('status') && isset($messages[session('status')]))
            <div class="notice notice-success">
                {{ $messages[session('status')] }}
            </div>
        @endif

        @if (($counts['overdue'] ?? 0) > 0 && $statusFilter !== 'overdue')
            <div class="notice notice-warning flex flex-wrap items-center justify-between gap-3">
                <span>
                    {{ __(':jumlah barang temuan sudah lewat 4 bulan dan belum diambil. Pertimbangkan untuk menghapusnya.', ['jumlah' => $counts['overdue']]) }}
                </span>
                <a href="{{ route('admin.reports.index', ['status' => 'overdue']) }}" class="font-semibold underline underline-offset-2">
                    {{ __('Lihat barang lewat 4 bulan') }}
                </a>
            </div>
        @endif

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.reports.index', ['status' => $key]) }}"
                   class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-clay-600 text-white shadow-sm' : 'border border-stone-300 bg-white/80 text-stone-700 hover:bg-white' }}">
                    <span>{{ $label }}</span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-cream-100 text-stone-700' }}">
                        {{ $counts[$key] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        @if ($reports->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5.25H6.75A2.25 2.25 0 014.5 19V5.25A2.25 2.25 0 016.75 3h7.5l5.25 5.25V19a2.25 2.25 0 01-2.25 2.25z" /></svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Tidak ada barang pada filter ini') }}</h3>
                <p class="mt-2 text-sm text-stone-600">
                    {{ __('Belum ada barang dengan status yang dipilih.') }}
                </p>
            </div>
        @else
            <div class="card overflow-hidden">
                <ul class="divide-y divide-stone-100">
                    @foreach ($reports as $report)
                        @php($isOverdue = $report->isOverdue())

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
                                            @if ($isOverdue)
                                                <span class="badge bg-amber-100 text-amber-800 ring-1 ring-inset ring-amber-200/70">
                                                    {{ __('Lewat 4 bulan') }}
                                                </span>
                                            @endif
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
                                            @if ($report->location_detail)
                                                ({{ $report->location_detail }})
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs text-stone-400">
                                            {{ __('Pelapor: :nama', ['nama' => $report->user->name]) }}
                                            · {{ __('Kejadian :tgl', ['tgl' => $report->incident_date->translatedFormat('d M Y')]) }}
                                            · {{ __('Dikirim :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y H:i')]) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-secondary btn-sm">
                                        {{ __('Lihat Detail') }}
                                    </a>

                                    <form method="POST" action="{{ route('admin.reports.destroy', $report) }}"
                                          onsubmit="return confirm('{{ __('Hapus barang ini? Tindakan ini tidak dapat dibatalkan.') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            {{ __('Hapus') }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            @if ($isOverdue)
                                <p class="mt-3 rounded-xl bg-amber-50 px-4 py-3 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-200/70">
                                    {{ __('Barang ini sudah lebih dari 4 bulan sejak ditemukan dan belum diambil. Pertimbangkan untuk menghapusnya.') }}
                                </p>
                            @endif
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
