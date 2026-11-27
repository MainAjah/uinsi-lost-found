<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ajukan Klaim Kepemilikan') }}
            </h2>
            <a href="{{ route('public.reports.show', $report) }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke detail barang') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Barang yang Diklaim') }}</h3>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $report->title }}</p>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $report->category->name }} · {{ $report->location->name }} · {{ $report->incident_date->translatedFormat('d M Y') }}
                </p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6 rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    {{ __('Alasan klaim dan bukti kepemilikan disimpan secara privat. Hanya Anda dan admin verifikator yang dapat melihatnya.') }}
                </div>

                <form method="POST" action="{{ route('reports.claims.store', $report) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="claim_reason" :value="__('Alasan Klaim')" />
                        <textarea id="claim_reason" name="claim_reason" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="{{ __('Jelaskan kapan dan di mana kemungkinan barang Anda tertinggal atau hilang.') }}">{{ old('claim_reason') }}</textarea>
                        <x-input-error :messages="$errors->get('claim_reason')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ownership_evidence" :value="__('Bukti / Ciri Khusus Kepemilikan')" />
                        <textarea id="ownership_evidence" name="ownership_evidence" rows="4" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="{{ __('Sebutkan ciri khusus yang tidak tampak di foto/deskripsi publik, misalnya isi dompet, nomor seri, stiker, atau wallpaper.') }}">{{ old('ownership_evidence') }}</textarea>
                        <x-input-error :messages="$errors->get('ownership_evidence')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="evidence_file" :value="__('Lampiran Bukti (opsional)')" />
                        <input id="evidence_file" name="evidence_file" type="file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                               class="mt-1 block w-full text-sm text-gray-700 file:me-3 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">
                        <p class="mt-1 text-xs text-gray-500">{{ __('JPG, PNG, WebP, atau PDF. Maksimal 2 MB. Disimpan di penyimpanan privat.') }}</p>
                        <x-input-error :messages="$errors->get('evidence_file')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-6">
                        <x-primary-button>{{ __('Kirim Klaim') }}</x-primary-button>
                        <a href="{{ route('public.reports.show', $report) }}" class="text-sm text-gray-600 underline hover:text-gray-900">{{ __('Batal') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
