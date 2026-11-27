<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Moderasi Laporan') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Tinjau laporan sebelum dipublikasikan ke halaman publik.') }}
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke dashboard admin') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @php
                $tabs = [
                    'pending_review' => __('Menunggu Review'),
                    'published' => __('Dipublikasikan'),
                    'rejected' => __('Ditolak'),
                    'all' => __('Semua'),
                ];
            @endphp

            <div class="flex flex-wrap gap-2">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('admin.reports.index', ['status' => $key]) }}"
                       class="inline-flex items-center gap-2 rounded-md px-3.5 py-2 text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-indigo-600 text-white' : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>{{ $label }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] {{ $statusFilter === $key ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }}">
                            {{ $counts[$key] ?? 0 }}
                        </span>
                    </a>
                @endforeach
            </div>

            @if ($reports->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-10 text-center">
                        <h3 class="text-base font-medium text-gray-900">{{ __('Tidak ada laporan pada filter ini') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Belum ada laporan dengan status yang dipilih.') }}
                        </p>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <ul class="divide-y divide-gray-100">
                        @foreach ($reports as $report)
                            <li class="p-6">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div class="flex min-w-0 flex-1 gap-4">
                                        @if ($report->photo_path)
                                            <img src="{{ asset('storage/'.$report->photo_path) }}"
                                                 alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                                                 class="h-16 w-16 shrink-0 rounded-md border border-gray-200 object-cover">
                                        @endif

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <x-report-status-badge :status="$report->status" />
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                                    {{ $report->type->label() }}
                                                </span>
                                            </div>

                                            <a href="{{ route('admin.reports.show', $report) }}"
                                               class="mt-2 block truncate text-base font-semibold text-gray-900 hover:text-indigo-700">
                                                {{ $report->title }}
                                            </a>

                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ __('Pelapor: :nama', ['nama' => $report->user->name]) }}
                                                · {{ $report->category->name }}
                                                · {{ $report->location->name }}
                                                @if ($report->location_detail)
                                                    ({{ $report->location_detail }})
                                                @endif
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ __('Kejadian :tgl · Dikirim :waktu', [
                                                    'tgl' => $report->incident_date->translatedFormat('d M Y'),
                                                    'waktu' => $report->created_at->translatedFormat('d M Y H:i'),
                                                ]) }}
                                            </p>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                        {{ __('Tinjau Detail') }}
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($reports->hasPages())
                    <div>
                        {{ $reports->links() }}
                    </div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
