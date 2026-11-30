<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <div>
                    <span class="eyebrow">{{ __('Perbarui laporan') }}</span>
                    <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                        {{ __('Ubah Laporan') }}
                    </h2>
                </div>
                <x-report-status-badge :status="$report->status" />
            </div>
            <a href="{{ route('reports.show', $report) }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke detail') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="notice notice-warning">
                {{ __('Setelah disimpan, laporan tetap berstatus "Menunggu Review". Perubahan Anda akan diperiksa ulang oleh admin.') }}
            </div>

            <div class="card p-6 sm:p-8">
                @include('reports._form', [
                    'report' => $report,
                    'action' => route('reports.update', $report),
                    'method' => 'PUT',
                    'submitLabel' => __('Simpan Perubahan'),
                    'cancelUrl' => route('reports.show', $report),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
