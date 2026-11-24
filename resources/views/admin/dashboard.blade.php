<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin') }}
            </h2>
            <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">
                {{ __('Admin') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-base font-semibold text-gray-900">{{ __('Kerangka area admin') }}</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ __('Halaman ini adalah kerangka awal area admin. Belum ada modul yang aktif, sehingga belum ada data yang dapat ditampilkan.') }}
                    </p>

                    <ul class="mt-4 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-300"></span>
                            <span>{{ __('Moderasi laporan — Tahap 6') }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-300"></span>
                            <span>{{ __('Moderasi klaim dan pencatatan pengembalian — Tahap 9') }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 inline-block h-2 w-2 rounded-full bg-gray-300"></span>
                            <span>{{ __('Pengelolaan kategori — Tahap 10') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-10 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <h3 class="mt-4 text-base font-medium text-gray-900">{{ __('Belum ada data untuk ditampilkan') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Antrean moderasi akan muncul di sini setelah modul laporan tersedia.') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
