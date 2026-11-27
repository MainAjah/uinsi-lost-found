<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Lengkapi Bukti Klaim') }}
            </h2>
            <a href="{{ route('claims.show', $claim) }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke detail klaim') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($claim->admin_note)
                <div class="rounded-md border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900">
                    <p class="font-semibold">{{ __('Permintaan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $claim->admin_note }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('claims.update', $claim) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="claim_reason" :value="__('Alasan Klaim')" />
                        <textarea id="claim_reason" name="claim_reason" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('claim_reason', $claim->claim_reason) }}</textarea>
                        <x-input-error :messages="$errors->get('claim_reason')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ownership_evidence" :value="__('Bukti / Ciri Khusus Kepemilikan')" />
                        <textarea id="ownership_evidence" name="ownership_evidence" rows="4" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('ownership_evidence', $claim->ownership_evidence) }}</textarea>
                        <x-input-error :messages="$errors->get('ownership_evidence')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="evidence_file" :value="__('Ganti Lampiran Bukti (opsional)')" />
                        <input id="evidence_file" name="evidence_file" type="file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                               class="mt-1 block w-full text-sm text-gray-700 file:me-3 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">
                        <x-input-error :messages="$errors->get('evidence_file')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-6">
                        <x-primary-button>{{ __('Simpan & Kirim Ulang') }}</x-primary-button>
                        <a href="{{ route('claims.show', $claim) }}" class="text-sm text-gray-600 underline hover:text-gray-900">{{ __('Batal') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
