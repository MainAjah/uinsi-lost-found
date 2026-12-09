<x-app-layout>
    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="notice notice-info">
                {{ __('Laporan baru akan berstatus "Menunggu Review". Laporan tidak tampil di halaman publik sampai disetujui admin.') }}
            </div>

            <div class="card p-6 sm:p-8">
                @include('reports._form', [
                    'report' => null,
                    'action' => route('reports.store'),
                    'method' => 'POST',
                    'submitLabel' => __('Kirim untuk Review'),
                    'cancelUrl' => route('reports.index'),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
