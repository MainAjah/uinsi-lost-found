<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Ubah Laporan') }}
                </h2>
                <x-report-status-badge :status="$report->status" />
            </div>
            <a href="{{ route('reports.show', $report) }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke detail') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6 rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        {{ __('Setelah disimpan, laporan tetap berstatus "Menunggu Review". Perubahan Anda akan diperiksa ulang oleh admin.') }}
                    </div>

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
    </div>
</x-app-layout>
