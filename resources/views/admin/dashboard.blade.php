<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin') }}
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.index') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                    {{ __('Antrean Moderasi (:jumlah)', ['jumlah' => $pendingReportsCount]) }}
                </a>
                <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-800">
                    {{ __('Admin') }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-base font-semibold text-gray-900">{{ __('Status Modul Admin') }}</h3>
                    <ul class="mt-4 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 inline-block h-2 w-2 rounded-full bg-green-500"></span>
                            <span>
                                <a href="{{ route('admin.reports.index') }}" class="font-medium text-indigo-700 hover:underline">
                                    {{ __('Moderasi laporan') }}
                                </a>
                                — {{ __(':jumlah laporan menunggu review', ['jumlah' => $pendingReportsCount]) }}
                            </span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 inline-block h-2 w-2 rounded-full bg-green-500"></span>
                            <span>
                                <a href="{{ route('admin.claims.index') }}" class="font-medium text-indigo-700 hover:underline">
                                    {{ __('Moderasi klaim dan pencatatan pengembalian') }}
                                </a>
                                — {{ __(':jumlah klaim aktif menunggu verifikasi', ['jumlah' => $pendingClaimsCount]) }}
                            </span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 inline-block h-2 w-2 rounded-full bg-green-500"></span>
                            <span>
                                <a href="{{ route('admin.categories.index') }}" class="font-medium text-indigo-700 hover:underline">
                                    {{ __('Pengelolaan kategori') }}
                                </a>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-100 px-6 py-4 flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-base font-semibold text-gray-900">{{ __('Antrean Laporan Menunggu Review') }}</h3>
                    <a href="{{ route('admin.reports.index') }}" class="text-sm text-indigo-600 hover:underline">
                        {{ __('Lihat semua') }}
                    </a>
                </div>

                @if ($pendingReports->isEmpty())
                    <div class="p-10 text-center">
                        <h4 class="text-base font-medium text-gray-900">{{ __('Tidak ada laporan menunggu review') }}</h4>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Semua laporan yang masuk sudah ditinjau.') }}
                        </p>
                    </div>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($pendingReports as $report)
                            <li class="p-6 flex flex-wrap items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-report-status-badge :status="$report->status" />
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                            {{ $report->type->label() }}
                                        </span>
                                    </div>
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="mt-1 block truncate text-base font-semibold text-gray-900 hover:text-indigo-700">
                                        {{ $report->title }}
                                    </a>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $report->user->name }} · {{ $report->category->name }} · {{ $report->location->name }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.reports.show', $report) }}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                    {{ __('Tinjau') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
