<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Detail Klaim') }}
                </h2>
                <x-claim-status-badge :status="$claim->status" />
            </div>

            <a href="{{ route('claims.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke klaim saya') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
                $messages = [
                    'claim-submitted' => __('Klaim berhasil dikirim dan menunggu verifikasi admin.'),
                    'claim-updated' => __('Bukti klaim berhasil diperbarui dan dikirim ulang untuk ditinjau.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($claim->admin_note)
                <div class="rounded-md border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900">
                    <p class="font-semibold">{{ __('Catatan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $claim->admin_note }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">
                <div class="border-b border-gray-100 pb-4">
                    <h3 class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Barang yang Diklaim') }}</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $claim->itemReport->title }}</p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Alasan Klaim (Privat)') }}</h3>
                    <p class="mt-2 whitespace-pre-line text-sm text-gray-800">{{ $claim->claim_reason }}</p>
                </div>

                <div class="rounded-md border border-amber-200 bg-amber-50 p-4 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-900">
                        {{ __('Bukti Kepemilikan (Privat)') }}
                    </h3>
                    <p class="whitespace-pre-line text-sm text-gray-900">{{ $claim->ownership_evidence }}</p>

                    @if ($claim->evidence_file_path)
                        <div class="pt-2">
                            <a href="{{ route('claims.evidence', $claim) }}"
                               target="_blank"
                               class="inline-flex items-center rounded-md border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                                {{ __('Lihat / Unduh Lampiran Bukti') }}
                            </a>
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 pt-4 text-xs text-gray-500">
                    <span>{{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}</span>

                    @if ($claim->claimant_id === Auth::id() && $claim->status === \App\Enums\ClaimStatus::NeedsMoreInfo)
                        <a href="{{ route('claims.edit', $claim) }}"
                           class="inline-flex items-center rounded-md bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-orange-700">
                            {{ __('Lengkapi Bukti Klaim') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
