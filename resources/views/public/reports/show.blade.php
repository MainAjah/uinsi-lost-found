<x-public-layout>
    <div class="page-shell py-10 sm:py-14">
        <div class="mx-auto max-w-4xl space-y-6">
            <a href="{{ route('home') }}#laporan-terbaru" class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 transition hover:text-clay-800">
                <span aria-hidden="true">←</span>
                {{ __('Kembali ke laporan terbaru') }}
            </a>

            <article class="card overflow-hidden">
                @if ($report->photo_path)
                    <div class="relative bg-cream-100">
                        <img src="{{ asset('storage/'.$report->photo_path) }}"
                             alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                             class="max-h-[28rem] w-full object-contain">
                    </div>
                @endif

                <div class="space-y-7 p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-clay-600 text-white' : 'bg-sage-600 text-white' }}">
                            {{ $report->type->label() }}
                        </span>
                        <x-report-status-badge :status="$report->status" />
                    </div>

                    <div>
                        <h1 class="text-balance font-display text-3xl leading-tight tracking-tight text-stone-900 sm:text-4xl">{{ $report->title }}</h1>
                        <p class="mt-2 text-sm text-stone-500">
                            {{ __('Dilaporkan :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y')]) }}
                        </p>
                    </div>

                    <dl class="grid gap-4 rounded-2xl border border-stone-200/70 bg-cream-50/80 p-5 sm:grid-cols-3">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-clay-100 text-clay-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Kategori') }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-stone-900">{{ $report->category->name }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Lokasi') }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-stone-900">
                                    {{ $report->location->name }}
                                    @if ($report->location_detail)
                                        <span class="block text-xs font-normal text-stone-500">{{ $report->location_detail }}</span>
                                    @endif
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Tanggal Kejadian') }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-stone-900">{{ $report->incident_date->translatedFormat('d M Y') }}</dd>
                            </div>
                        </div>
                    </dl>

                    <div>
                        <h2 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Deskripsi') }}</h2>
                        <p class="mt-3 whitespace-pre-line text-[15px] leading-relaxed text-stone-700">{{ $report->description }}</p>
                    </div>

                    <div class="flex items-start gap-3 rounded-2xl border border-sage-200/70 bg-sage-50/70 p-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage-100 text-sage-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                        </span>
                        <p class="text-xs leading-relaxed text-sage-900/80">
                            {{ __('Informasi kontak pelapor dan detail ciri khusus dijaga tetap privat untuk melindungi privasi serta proses verifikasi kepemilikan.') }}
                        </p>
                    </div>

                    @if ($report->type === \App\Enums\ReportType::Found && $report->status->acceptsClaims())
                        <div class="border-t border-stone-100 pt-7">
                            @guest
                                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-cream-50 p-5">
                                    <p class="text-sm text-stone-600">{{ __('Merasa barang ini milik Anda? Masuk untuk mengajukan klaim kepemilikan.') }}</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary">
                                        {{ __('Masuk untuk Klaim') }}
                                    </a>
                                </div>
                            @else
                                @if ($report->isOwnedBy(Auth::user()))
                                    <p class="text-sm text-stone-500">{{ __('Ini adalah laporan yang Anda buat sendiri.') }}</p>
                                @elseif ($existingClaim)
                                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-cream-50 p-5">
                                        <p class="text-sm text-stone-700">{{ __('Anda sudah mengajukan klaim untuk barang ini.') }}</p>
                                        <a href="{{ route('claims.show', $existingClaim) }}" class="btn btn-secondary">
                                            {{ __('Lihat Status Klaim') }}
                                        </a>
                                    </div>
                                @elseif ($report->isClaimableBy(Auth::user()))
                                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-clay-200/70 bg-clay-50/70 p-5">
                                        <p class="max-w-md text-sm text-clay-900/80">{{ __('Bukti kepemilikan Anda disimpan secara privat dan hanya dapat dilihat oleh admin.') }}</p>
                                        <a href="{{ route('reports.claims.create', $report) }}" class="btn btn-primary">
                                            {{ __('Ajukan Klaim Kepemilikan') }}
                                        </a>
                                    </div>
                                @else
                                    <p class="text-sm text-stone-500">{{ __('Laporan ini sudah memiliki klaim yang disetujui.') }}</p>
                                @endif
                            @endguest
                        </div>
                    @endif
                </div>
            </article>

            <x-report-matches :matches="$matches" />
        </div>
    </div>
</x-public-layout>
