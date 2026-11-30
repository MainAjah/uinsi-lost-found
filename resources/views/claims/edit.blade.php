<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Verifikasi kepemilikan') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Lengkapi Bukti Klaim') }}
                </h2>
            </div>
            <a href="{{ route('claims.show', $claim) }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke detail klaim') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            @if ($claim->admin_note)
                <div class="notice notice-warning">
                    <p class="font-semibold">{{ __('Permintaan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $claim->admin_note }}</p>
                </div>
            @endif

            <div class="card p-6 sm:p-8">
                <form method="POST" action="{{ route('claims.update', $claim) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="claim_reason" :value="__('Alasan Klaim')" />
                        <textarea id="claim_reason" name="claim_reason" rows="3" required
                                  class="field">{{ old('claim_reason', $claim->claim_reason) }}</textarea>
                        <x-input-error :messages="$errors->get('claim_reason')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ownership_evidence" :value="__('Bukti / Ciri Khusus Kepemilikan')" />
                        <textarea id="ownership_evidence" name="ownership_evidence" rows="4" required
                                  class="field">{{ old('ownership_evidence', $claim->ownership_evidence) }}</textarea>
                        <x-input-error :messages="$errors->get('ownership_evidence')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="evidence_file" :value="__('Ganti Lampiran Bukti (opsional)')" />
                        <input id="evidence_file" name="evidence_file" type="file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                               class="block w-full cursor-pointer rounded-xl border border-stone-300 bg-white/80 text-sm text-stone-600 file:me-3 file:rounded-l-xl file:border-0 file:bg-cream-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-cream-200">
                        <x-input-error :messages="$errors->get('evidence_file')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-stone-100 pt-6">
                        <x-primary-button>{{ __('Simpan & Kirim Ulang') }}</x-primary-button>
                        <a href="{{ route('claims.show', $claim) }}" class="link text-sm">{{ __('Batal') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
