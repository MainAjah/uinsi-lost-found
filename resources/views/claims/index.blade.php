<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="eyebrow">{{ __('Verifikasi kepemilikan') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Klaim Saya') }}
                </h2>
                <p class="mt-1.5 text-sm text-stone-600">
                    {{ __('Daftar klaim kepemilikan barang temuan yang pernah Anda ajukan.') }}
                </p>
            </div>

            <a href="{{ route('public.reports.index', ['type' => 'found']) }}" class="btn btn-secondary btn-sm">
                {{ __('Cari Barang Temuan') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell space-y-6 py-8 sm:py-10">
        @if ($claims->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Belum ada klaim') }}</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-stone-600">
                    {{ __('Anda belum mengajukan klaim untuk barang temuan apa pun.') }}
                </p>
                <div class="mt-6">
                    <a href="{{ route('public.reports.index', ['type' => 'found']) }}" class="btn btn-primary btn-sm">
                        {{ __('Lihat Barang Temuan') }}
                    </a>
                </div>
            </div>
        @else
            <div class="card overflow-hidden">
                <ul class="divide-y divide-stone-100">
                    @foreach ($claims as $claim)
                        <li class="flex flex-wrap items-center justify-between gap-4 p-5 transition hover:bg-cream-50/60 sm:p-6">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-claim-status-badge :status="$claim->status" />
                                    <span class="text-xs text-stone-400">
                                        {{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}
                                    </span>
                                </div>

                                <a href="{{ route('claims.show', $claim) }}"
                                   class="mt-2 block truncate text-base font-semibold text-stone-900 transition hover:text-clay-800">
                                    {{ $claim->itemReport->title }}
                                </a>

                                <p class="mt-1 text-sm text-stone-600">
                                    {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('claims.show', $claim) }}" class="btn btn-secondary btn-sm">
                                    {{ __('Detail Klaim') }}
                                </a>

                                @if ($claim->status === \App\Enums\ClaimStatus::NeedsMoreInfo)
                                    <a href="{{ route('claims.edit', $claim) }}" class="btn btn-primary btn-sm">
                                        {{ __('Lengkapi Bukti') }}
                                    </a>
                                @endif
                            </div>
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
