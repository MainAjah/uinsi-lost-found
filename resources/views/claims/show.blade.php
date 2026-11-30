<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Verifikasi kepemilikan') }}</span>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h2 class="font-display text-2xl tracking-tight text-stone-900">
                        {{ __('Detail Klaim') }}
                    </h2>
                    <x-claim-status-badge :status="$claim->status" />
                </div>
            </div>

            <a href="{{ route('claims.index') }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke klaim saya') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-6">
            @php
                $messages = [
                    'claim-submitted' => __('Klaim berhasil dikirim dan menunggu verifikasi admin.'),
                    'claim-updated' => __('Bukti klaim berhasil diperbarui dan dikirim ulang untuk ditinjau.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($claim->admin_note)
                <div class="notice notice-warning">
                    <p class="font-semibold">{{ __('Catatan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $claim->admin_note }}</p>
                </div>
            @endif

            <div class="card p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-stone-100 pb-5">
                    <div>
                        <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Barang yang Diklaim') }}</h3>
                        <p class="mt-1.5 font-display text-xl font-semibold text-stone-900">{{ $claim->itemReport->title }}</p>
                        <p class="mt-1 text-sm text-stone-600">
                            {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                        </p>
                    </div>
                    <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                        {{ $claim->itemReport->type->label() }}
                    </span>
                </div>

                <div class="mt-6">
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Alasan Klaim (Privat)') }}</h3>
                    <p class="mt-3 whitespace-pre-line text-[15px] leading-relaxed text-stone-700">{{ $claim->claim_reason }}</p>
                </div>

                <div class="mt-6 rounded-2xl border border-amber-200/80 bg-amber-50/70 p-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em] text-amber-900">
                                {{ __('Bukti Kepemilikan (Privat)') }}
                            </h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-stone-900">{{ $claim->ownership_evidence }}</p>

                            @if ($claim->evidence_file_path)
                                <div class="mt-3">
                                    <a href="{{ route('claims.evidence', $claim) }}"
                                       target="_blank"
                                       class="btn btn-secondary btn-sm">
                                        {{ __('Lihat / Unduh Lampiran Bukti') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-stone-100 pt-5 text-xs text-stone-500">
                    <span>{{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}</span>

                    @if ($claim->claimant_id === Auth::id() && $claim->status === \App\Enums\ClaimStatus::NeedsMoreInfo)
                        <a href="{{ route('claims.edit', $claim) }}" class="btn btn-primary btn-sm">
                            {{ __('Lengkapi Bukti Klaim') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
