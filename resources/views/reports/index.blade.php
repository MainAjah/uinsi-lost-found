<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Laporan Saya') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Semua laporan milik Anda, termasuk yang belum disetujui.') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.create', ['type' => 'lost']) }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ __('Laporkan Barang Hilang') }}
                </a>
                <a href="{{ route('reports.create', ['type' => 'found']) }}"
                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ __('Laporkan Barang Ditemukan') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @php
                $messages = [
                    'report-created' => __('Laporan berhasil dikirim dan sedang menunggu review admin.'),
                    'report-updated' => __('Perubahan laporan berhasil disimpan dan tetap menunggu review admin.'),
                    'report-deleted' => __('Laporan berhasil dihapus dari daftar Anda.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($reports->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-10 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        <h3 class="mt-4 text-base font-medium text-gray-900">{{ __('Belum ada laporan') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Buat laporan barang hilang atau barang ditemukan untuk memulai.') }}
                        </p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                                {{ __('Barang Hilang') }}
                            </a>
                            <a href="{{ route('reports.create', ['type' => 'found']) }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                                {{ __('Barang Ditemukan') }}
                            </a>
                        </div>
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

                                            <a href="{{ route('reports.show', $report) }}"
                                               class="mt-2 block truncate text-base font-semibold text-gray-900 hover:text-indigo-700">
                                                {{ $report->title }}
                                            </a>

                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $report->category->name }} · {{ $report->location->name }}
                                                @if ($report->location_detail)
                                                    ({{ $report->location_detail }})
                                                @endif
                                                · {{ $report->incident_date->translatedFormat('d M Y') }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                {{ __('Dibuat :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y H:i')]) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('reports.show', $report) }}"
                                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                            {{ __('Detail') }}
                                        </a>

                                        @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                                            <a href="{{ route('reports.edit', $report) }}"
                                               class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                {{ __('Ubah') }}
                                            </a>

                                            <form method="POST" action="{{ route('reports.destroy', $report) }}"
                                                  onsubmit="return confirm('{{ __('Hapus laporan ini? Laporan akan dihapus dari daftar Anda.') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                    {{ __('Hapus') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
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
