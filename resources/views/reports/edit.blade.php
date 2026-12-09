<x-app-layout>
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
