<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Laporan') }}
            </h2>
            <a href="{{ route('reports.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke laporan saya') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6 rounded-md border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                        {{ __('Laporan baru akan berstatus "Menunggu Review". Laporan tidak tampil di halaman publik sampai disetujui admin.') }}
                    </div>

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
    </div>
</x-app-layout>
