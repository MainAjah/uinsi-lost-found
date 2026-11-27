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
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('reports.create', ['type' => 'lost']) }}"
                           class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-indigo-700">
                            {{ __('Laporkan Barang Hilang') }}
                        </a>
                        <a href="{{ route('reports.create', ['type' => 'found']) }}"
                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50">
                            {{ __('Laporkan Barang Ditemukan') }}
                        </a>
                        <a href="{{ route('reports.index') }}"
                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50">
                            {{ __('Lihat Laporan Saya') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-10 text-center">
                    <h3 class="text-base font-medium text-gray-900">{{ __('Kelola Laporan Anda') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Gunakan menu Laporan Saya untuk memantau status review atau membuat laporan baru.') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
