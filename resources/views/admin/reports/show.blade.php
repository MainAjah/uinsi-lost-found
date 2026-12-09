<x-app-layout>
    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-6">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="eyebrow">{{ __('Detail barang') }}</span>
                    <div class="mt-1 flex flex-wrap items-center gap-2.5">
                        <h1 class="font-display text-2xl tracking-tight text-stone-900">{{ $report->title }}</h1>
                        <x-report-status-badge :status="$report->status" />
                        @if ($report->isOverdue())
                            <span class="badge bg-amber-100 text-amber-800 ring-1 ring-inset ring-amber-200/70">
                                {{ __('Lewat 4 bulan') }}
                            </span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">
                    {{ __('Kembali ke daftar barang') }}
                </a>
            </div>

            @if ($report->isOverdue())
                <div class="notice notice-warning">
                    {{ __('Barang ini sudah lebih dari 4 bulan sejak ditemukan dan belum diambil. Pertimbangkan untuk menghapusnya.') }}
                </div>
            @endif

            @php
                $messages = [
                    'report-approved' => __('Laporan disetujui dan sekarang berstatus Dipublikasikan.'),
                    'report-rejected' => __('Laporan ditolak dengan alasan yang telah dicatat.'),
                    'report-returned' => __('Serah terima barang berhasil dikonfirmasi. Status laporan sekarang Sudah Dikembalikan.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($errors->has('status'))
                <div class="notice notice-danger">
                    {{ $errors->first('status') }}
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
                        @if ($report->brand)
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Merek') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-stone-900">{{ $report->brand }}</dd>
                            </div>
                        @endif
                        @if ($report->color)
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Warna') }}</dt>
                                <dd class="mt-1 text-sm font-medium text-stone-900">{{ $report->color }}</dd>
                            </div>
                        @endif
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

                    <div class="rounded-2xl border border-amber-200/80 bg-amber-50/70 p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-900">
                                    {{ __('Informasi Privat Pelapor (Khusus Admin)') }}
                                </h3>

                                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                    <div>
                                        <dt class="text-xs text-amber-800">{{ __('Nama Pelapor') }}</dt>
                                        <dd class="font-medium text-stone-900">{{ $report->user->name }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-amber-800">{{ __('Email') }}</dt>
                                        <dd class="font-medium text-stone-900">{{ $report->user->email }}</dd>
                                    </div>
                                </dl>

                                <div class="mt-3 border-t border-amber-200/80 pt-3">
                                    <p class="text-xs font-medium text-amber-900">{{ __('Ciri Khusus / Detail Privat') }}</p>
                                    @if ($report->private_details)
                                        <p class="mt-1 whitespace-pre-line text-sm text-stone-900">{{ $report->private_details }}</p>
                                    @else
                                        <p class="mt-1 text-sm italic text-stone-500">{{ __('Tidak ada detail privat yang dicantumkan.') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($report->reviewed_at)
                        <div class="rounded-2xl border border-stone-200/70 bg-cream-50/80 p-4 text-sm text-stone-700">
                            <p>
                                {{ __('Ditinjau oleh :admin pada :waktu', [
                                    'admin' => $report->reviewer?->name ?? __('Admin'),
                                    'waktu' => $report->reviewed_at->translatedFormat('d M Y H:i'),
                                ]) }}
                            </p>
                            @if ($report->rejection_reason)
                                <p class="mt-1 text-rose-700">
                                    <span class="font-semibold">{{ __('Alasan penolakan:') }}</span>
                                    {{ $report->rejection_reason }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-stone-900">{{ __('Setujui Laporan') }}</h3>
                                <p class="mt-1 text-sm text-stone-600">
                                    {{ __('Laporan yang disetujui akan berstatus Dipublikasikan dan tampil pada halaman publik.') }}
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.reports.approve', $report) }}" class="mt-5">
                            @csrf
                            <button type="submit" class="btn w-full bg-sage-600 text-white hover:bg-sage-700">
                                {{ __('Setujui & Publikasikan') }}
                            </button>
                        </form>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-stone-900">{{ __('Tolak Laporan') }}</h3>
                                <p class="mt-1 text-sm text-stone-600">
                                    {{ __('Alasan penolakan wajib diisi agar pelapor mengetahui kekurangannya.') }}
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.reports.reject', $report) }}" class="mt-5 space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="rejection_reason" :value="__('Alasan Penolakan')" />
                                <textarea id="rejection_reason"
                                          name="rejection_reason"
                                          rows="3"
                                          required
                                          class="field focus:border-rose-400 focus:ring-rose-200"
                                          placeholder="{{ __('Contoh: Deskripsi barang belum jelas atau mengandung data sensitif.') }}">{{ old('rejection_reason') }}</textarea>
                                <x-input-error :messages="$errors->get('rejection_reason')" class="mt-2" />
                            </div>

                            <button type="submit" class="btn w-full bg-rose-600 text-white hover:bg-rose-700">
                                {{ __('Tolak Laporan') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($report->type === \App\Enums\ReportType::Found && $report->status === \App\Enums\ReportStatus::Published)
                <div class="card flex flex-wrap items-center justify-between gap-4 border-sky-200/80 p-6">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Konfirmasi Serah Terima Barang') }}</h3>
                        <p class="mt-1 text-sm text-stone-600">
                            {{ __('Tandai laporan ini sudah dikembalikan setelah barang diserahkan kepada pemiliknya.') }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.return', $report) }}">
                        @csrf
                        <button type="submit" class="btn bg-sky-600 text-white hover:bg-sky-700">
                            {{ __('Tandai Sudah Dikembalikan') }}
                        </button>
                    </form>
                </div>
            @endif

            <div class="card border-rose-200/70 p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Hapus Barang') }}</h3>
                        <p class="mt-1 max-w-xl text-sm text-stone-600">
                            {{ __('Barang akan dihapus dari daftar dan pelapor akan menerima notifikasi. Tindakan ini tidak dapat dibatalkan.') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.reports.destroy', $report) }}"
                          onsubmit="return confirm('{{ __('Hapus barang ini? Tindakan ini tidak dapat dibatalkan.') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            {{ __('Hapus Barang') }}
                        </button>
                    </form>
                </div>
            </div>

            @if ($activityLogs->isNotEmpty())
                <div class="card overflow-hidden">
                    <div class="border-b border-stone-100 px-6 py-4">
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Riwayat Aktivitas Admin') }}</h3>
                    </div>
                    <ul class="divide-y divide-stone-100">
                        @foreach ($activityLogs as $log)
                            <li class="flex flex-wrap items-center justify-between gap-2 px-6 py-3 text-sm text-stone-700">
                                <span>
                                    <span class="font-medium">{{ $log->actor?->name ?? __('Admin') }}</span>
                                    — <code class="rounded bg-cream-100 px-1.5 py-0.5 text-xs">{{ $log->action }}</code>
                                </span>
                                <span class="text-xs text-stone-400">
                                    {{ $log->created_at->translatedFormat('d M Y H:i') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
