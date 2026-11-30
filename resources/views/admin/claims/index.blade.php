<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Area admin') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Moderasi Klaim Kepemilikan') }}
                </h2>
                <p class="mt-1.5 text-sm text-stone-600">
                    {{ __('Verifikasi bukti klaim dan catat pengembalian barang temuan.') }}
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke dashboard admin') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">

        @php
            $tabs = [
                'active' => __('Antrean Aktif'),
                'needs_more_info' => __('Perlu Info'),
                'approved' => __('Disetujui'),
                'rejected' => __('Ditolak'),
                'all' => __('Semua'),
            ];
        @endphp

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.claims.index', ['status' => $key]) }}"
                   class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-clay-600 text-white shadow-sm' : 'border border-stone-300 bg-white/80 text-stone-700 hover:bg-white' }}">
                    <span>{{ $label }}</span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-cream-100 text-stone-700' }}">
                        {{ $counts[$key] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        @if ($claims->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Tidak ada klaim pada filter ini') }}</h3>
                <p class="mt-2 text-sm text-stone-600">
                    {{ __('Belum ada pengajuan klaim dengan status yang dipilih.') }}
                </p>
            </div>
        @else
            <div class="card overflow-hidden">
                <ul class="divide-y divide-stone-100">
                    @foreach ($claims as $claim)
                        <li class="flex flex-wrap items-center justify-between gap-4 p-5 transition hover:bg-cream-50/60 sm:p-6">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-claim-status-badge :status="$claim->status" />
                                    <x-report-status-badge :status="$claim->itemReport->status" />
                                </div>

                                <a href="{{ route('admin.claims.show', $claim) }}"
                                   class="mt-2 block truncate text-base font-semibold text-stone-900 transition hover:text-clay-700">
                                    {{ $claim->itemReport->title }}
                                </a>

                                <p class="mt-1 text-sm text-stone-600">
                                    {{ __('Pemohon: :nama (:email)', ['nama' => $claim->claimant->name, 'email' => $claim->claimant->email]) }}
                                    · {{ $claim->itemReport->location->name }}
                                </p>

                                <p class="mt-1 text-xs text-stone-400">
                                    {{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}
                                </p>
                            </div>

                            <a href="{{ route('admin.claims.show', $claim) }}" class="btn btn-secondary btn-sm">
                                {{ __('Periksa Klaim') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($claims->hasPages())
                <div>
                    {{ $claims->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
