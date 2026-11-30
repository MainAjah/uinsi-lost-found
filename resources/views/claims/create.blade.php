<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Verifikasi kepemilikan') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Ajukan Klaim Kepemilikan') }}
                </h2>
            </div>
            <a href="{{ route('public.reports.show', $report) }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke detail barang') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="card-muted p-5 sm:p-6">
                <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Barang yang Diklaim') }}</h3>
                <p class="mt-1.5 font-display text-xl font-semibold text-stone-900">{{ $report->title }}</p>
                <p class="mt-1 text-sm text-stone-600">
                    {{ $report->category->name }} · {{ $report->location->name }} · {{ $report->incident_date->translatedFormat('d M Y') }}
                </p>
            </div>

            <div class="card p-6 sm:p-8">
                <div class="notice notice-warning mb-6">
                    {{ __('Alasan klaim dan bukti kepemilikan disimpan secara privat. Hanya Anda dan admin verifikator yang dapat melihatnya.') }}
                </div>

                <form method="POST" action="{{ route('reports.claims.store', $report) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="claim_reason" :value="__('Alasan Klaim')" />
                        <textarea id="claim_reason" name="claim_reason" rows="3" required
                                  class="field"
                                  placeholder="{{ __('Jelaskan kapan dan di mana kemungkinan barang Anda tertinggal atau hilang.') }}">{{ old('claim_reason') }}</textarea>
                        <x-input-error :messages="$errors->get('claim_reason')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ownership_evidence" :value="__('Bukti / Ciri Khusus Kepemilikan')" />
                        <textarea id="ownership_evidence" name="ownership_evidence" rows="4" required
                                  class="field"
                                  placeholder="{{ __('Sebutkan ciri khusus yang tidak tampak di foto/deskripsi publik, misalnya isi dompet, nomor seri, stiker, atau wallpaper.') }}">{{ old('ownership_evidence') }}</textarea>
                        <x-input-error :messages="$errors->get('ownership_evidence')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="evidence_file" :value="__('Lampiran Bukti (opsional)')" />
                        <input id="evidence_file" name="evidence_file" type="file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                               class="block w-full cursor-pointer rounded-xl border border-stone-300 bg-white/80 text-sm text-stone-600 file:me-3 file:rounded-l-xl file:border-0 file:bg-cream-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-cream-200">
                        <p class="mt-1.5 text-xs text-stone-500">{{ __('JPG, PNG, WebP, atau PDF. Maksimal 2 MB. Disimpan di penyimpanan privat.') }}</p>
                        <x-input-error :messages="$errors->get('evidence_file')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-stone-100 pt-6">
                        <x-primary-button>{{ __('Kirim Klaim') }}</x-primary-button>
                        <a href="{{ route('public.reports.show', $report) }}" class="link text-sm">{{ __('Batal') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
