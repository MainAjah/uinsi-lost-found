<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <span class="eyebrow">{{ __('Detail laporan') }}</span>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h2 class="font-display text-2xl tracking-tight text-stone-900">
                        {{ $report->title }}
                    </h2>
                    <x-report-status-badge :status="$report->status" />
                </div>
            </div>

            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke laporan saya') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-6">

            @php
                $messages = [
                    'report-created' => __('Laporan berhasil dikirim dan sedang menunggu review admin.'),
                    'report-updated' => __('Perubahan laporan berhasil disimpan dan tetap menunggu review admin.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                <div class="notice notice-info">
                    {{ __('Laporan ini sedang menunggu review admin dan belum ditampilkan di halaman publik.') }}
                </div>
            @endif

            @if ($report->status === \App\Enums\ReportStatus::Rejected && $report->rejection_reason)
                <div class="notice notice-danger">
                    <p class="font-semibold">{{ __('Alasan Penolakan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $report->rejection_reason }}</p>
                </div>
            @endif

            <div class="card overflow-hidden">
                @if ($report->photo_path)
                    <div class="bg-cream-100">
                        <img src="{{ asset('storage/'.$report->photo_path) }}"
                             alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                             class="max-h-80 w-full object-contain">
                    </div>
                @endif

                <div class="space-y-7 p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-clay-600 text-white' : 'bg-sage-600 text-white' }}">
                            {{ $report->type->label() }}
                        </span>
                        <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                            {{ $report->category->name }}
                        </span>
                    </div>

                    <dl class="grid gap-4 rounded-2xl border border-stone-200/70 bg-cream-50/80 p-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Jenis Laporan') }}</dt>
                            <dd class="mt-1 text-sm font-medium text-stone-900">{{ $report->type->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Kategori') }}</dt>
                            <dd class="mt-1 text-sm font-medium text-stone-900">{{ $report->category->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Lokasi') }}</dt>
                            <dd class="mt-1 text-sm font-medium text-stone-900">
                                {{ $report->location->name }}
                                @if ($report->location_detail)
                                    <span class="block text-xs font-normal text-stone-500">{{ $report->location_detail }}</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Tanggal Kejadian') }}</dt>
                            <dd class="mt-1 text-sm font-medium text-stone-900">{{ $report->incident_date->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>

                    <div>
                        <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Deskripsi Publik') }}</h3>
                        <p class="mt-3 whitespace-pre-line text-[15px] leading-relaxed text-stone-700">{{ $report->description }}</p>
                    </div>

                    <div class="rounded-2xl border border-amber-200/80 bg-amber-50/80 p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-900">
                                    {{ __('Ciri Khusus / Detail Privat') }}
                                </h3>
                                <p class="mt-1 text-xs text-amber-800">
                                    {{ __('Hanya Anda dan admin yang dapat melihat bagian ini. Tidak pernah ditampilkan di halaman publik.') }}
                                </p>
                                @if ($report->private_details)
                                    <p class="mt-2 whitespace-pre-line text-sm text-stone-900">{{ $report->private_details }}</p>
                                @else
                                    <p class="mt-2 text-sm italic text-stone-500">{{ __('Tidak ada detail privat yang dicantumkan.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-stone-100 pt-5 text-xs text-stone-500">
                        <div>
                            <span>{{ __('Dibuat :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y H:i')]) }}</span>
                            @if ($report->reviewed_at)
                                · <span>{{ __('Ditinjau :waktu', ['waktu' => $report->reviewed_at->translatedFormat('d M Y H:i')]) }}</span>
                            @endif
                        </div>

                        @if ($report->isOwnedBy(Auth::user()) && $report->status === \App\Enums\ReportStatus::PendingReview)
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-secondary btn-sm">
                                    {{ __('Ubah Laporan') }}
                                </a>

                                <form method="POST" action="{{ route('reports.destroy', $report) }}"
                                      onsubmit="return confirm('{{ __('Hapus laporan ini? Laporan akan dihapus dari daftar Anda.') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        {{ __('Hapus Laporan') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-report-matches :matches="$matches" />

        </div>
    </div>
</x-app-layout>
