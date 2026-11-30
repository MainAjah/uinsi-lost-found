<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Area admin') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Dashboard Admin') }}
                </h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-sm">
                    {{ __('Antrean Moderasi (:jumlah)', ['jumlah' => $pendingReportsCount]) }}
                </a>
                <span class="badge bg-clay-100 text-clay-800 ring-1 ring-inset ring-clay-200/70">
                    {{ __('Admin') }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Laporan menunggu') }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl tracking-tight text-stone-900">{{ $pendingReportsCount }}</p>
                <a href="{{ route('admin.reports.index') }}" class="link mt-1 inline-flex text-xs">{{ __('Tinjau sekarang') }} →</a>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Klaim aktif') }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sage-100 text-sage-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl tracking-tight text-stone-900">{{ $pendingClaimsCount }}</p>
                <a href="{{ route('admin.claims.index') }}" class="link mt-1 inline-flex text-xs">{{ __('Verifikasi klaim') }} →</a>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Kategori') }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-clay-100 text-clay-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl tracking-tight text-stone-900">{{ $categoriesCount }}</p>
                <a href="{{ route('admin.categories.index') }}" class="link mt-1 inline-flex text-xs">{{ __('Kelola kategori') }} →</a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[0.9fr_1.4fr]">
            <div class="card p-6">
                <h3 class="text-sm font-semibold text-stone-900">{{ __('Status Modul Admin') }}</h3>
                <ul class="mt-4 space-y-3 text-sm text-stone-600">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full bg-sage-500"></span>
                        <span>
                            <a href="{{ route('admin.reports.index') }}" class="font-medium text-stone-800 transition hover:text-clay-700">
                                {{ __('Moderasi laporan') }}
                            </a>
                            <span class="block text-xs text-stone-500">{{ __(':jumlah laporan menunggu review', ['jumlah' => $pendingReportsCount]) }}</span>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full bg-sage-500"></span>
                        <span>
                            <a href="{{ route('admin.claims.index') }}" class="font-medium text-stone-800 transition hover:text-clay-700">
                                {{ __('Moderasi klaim') }}
                            </a>
                            <span class="block text-xs text-stone-500">{{ __(':jumlah klaim aktif menunggu verifikasi', ['jumlah' => $pendingClaimsCount]) }}</span>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full bg-sage-500"></span>
                        <span>
                            <a href="{{ route('admin.categories.index') }}" class="font-medium text-stone-800 transition hover:text-clay-700">
                                {{ __('Pengelolaan kategori') }}
                            </a>
                            <span class="block text-xs text-stone-500">{{ __('Atur kategori yang tampil pada form laporan.') }}</span>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-stone-900">{{ __('Antrean Laporan Menunggu Review') }}</h3>
                    <a href="{{ route('admin.reports.index') }}" class="link text-xs">{{ __('Lihat semua') }}</a>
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
