<x-public-layout>
    @php($canViewDetails = Auth::user()?->isAdmin() ?? false)

    <div class="page-shell py-10 sm:py-14">
        <div class="mx-auto max-w-4xl space-y-6">
            <a href="{{ route('home') }}#laporan-terbaru" class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 transition hover:text-clay-800">
                <span aria-hidden="true">←</span>
                {{ __('Kembali ke laporan terbaru') }}
            </a>

            <article class="card overflow-hidden">
                @if ($report->type === \App\Enums\ReportType::Found && ! $canViewDetails)
                    <div class="relative bg-cream-100">
                        <x-report-photo :report="$report"
                                        :alt="__('Foto :barang', ['barang' => $report->title])"
                                        class="max-h-[28rem] w-full object-contain" />

                        <div class="border-t border-clay-200/70 bg-clay-50/80 px-5 py-4">
                            <p class="text-sm font-medium text-clay-900">
                                datangin pusat pengumpulan barang dan jelaskan detail dan kronologinya
                            </p>
                        </div>
                    </div>
                @else
                    <div class="relative bg-cream-100">
                        <x-report-photo :report="$report"
                                        :alt="__('Foto :barang', ['barang' => $report->title])"
                                        class="max-h-[28rem] w-full object-contain" />
                    </div>
                @endif

                <div class="space-y-7 p-6 sm:p-8">
                    @if ($canViewDetails)
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-clay-600 text-white' : 'bg-sage-600 text-white' }}">
                                {{ $report->type->label() }}
                            </span>
                            <x-report-status-badge :status="$report->status" />
                        </div>
                    @endif

                    <div>
                        <h1 class="text-balance font-display text-3xl leading-tight tracking-tight text-stone-900 sm:text-4xl">{{ $report->title }}</h1>
                        @if ($canViewDetails)
                            <p class="mt-2 text-sm text-stone-500">
                                {{ __('Dilaporkan :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y')]) }}
                            </p>
                        @else
                            <p class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-stone-600">
                                <svg class="h-4 w-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                {{ __('Tanggal kejadian: :tanggal', ['tanggal' => $report->incident_date->translatedFormat('d M Y')]) }}
                            </p>
                        @endif
                    </div>

                    @if ($canViewDetails)
                        <dl class="grid gap-4 rounded-2xl border border-stone-200/70 bg-cream-50/80 p-5 sm:grid-cols-2 lg:grid-cols-3">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-clay-100 text-clay-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
                                </span>
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Kategori') }}</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-stone-900">{{ $report->category->name }}</dd>
                                </div>
                            </div>
                            @if ($report->brand)
                                <div class="flex items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cream-100 text-stone-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Merek') }}</dt>
                                        <dd class="mt-0.5 text-sm font-medium text-stone-900">{{ $report->brand }}</dd>
                                    </div>
                                </div>
                            @endif
                            @if ($report->color)
                                <div class="flex items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z" /></svg>
                                    </span>
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500">{{ __('Warna') }}</dt>
                                        <dd class="mt-0.5 text-sm font-medium text-stone-900">{{ $report->color }}</dd>
                                    </div>
                                </div>
                            @endif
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
                    @else
                        <div class="flex items-start gap-3 rounded-2xl border border-sage-200/70 bg-sage-50/70 p-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage-100 text-sage-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                            </span>
                            <p class="text-xs leading-relaxed text-sage-900/80">
                                {{ __('Detail barang seperti merek, warna, kategori, lokasi, dan deskripsi hanya dapat dilihat oleh admin.') }}
                                @if ($report->type === \App\Enums\ReportType::Found)
                                    {{ __('Foto asli barang temuan juga hanya dapat dilihat oleh admin.') }}
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </article>

            <x-report-matches :matches="$matches" />
        </div>
    </div>
</x-public-layout>
