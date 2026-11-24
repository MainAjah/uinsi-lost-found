<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                {{ Auth::user()->role->label() }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-base font-semibold text-gray-900">
                        {{ __('Selamat datang, :nama', ['nama' => Auth::user()->name]) }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">{{ Auth::user()->email }}</p>
                    <p class="mt-3 text-sm text-gray-600">
                        {{ __('Modul laporan barang hilang dan barang ditemukan akan tersedia pada Tahap 5.') }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-10 text-center">
                    <h3 class="text-base font-medium text-gray-900">{{ __('Belum ada laporan') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Daftar laporan Anda akan muncul di sini setelah modul laporan tersedia.') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
