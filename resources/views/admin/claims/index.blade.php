<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Moderasi Klaim Kepemilikan') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Verifikasi bukti klaim dan catat pengembalian barang temuan.') }}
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
                    'active' => __('Antrean Aktif'),
                    'needs_more_info' => __('Perlu Info'),
                    'approved' => __('Disetujui'),
                    'rejected' => __('Ditolak'),
                    'all' => __('Semua'),
                ];
            @endphp

            <div class="flex flex-wrap gap-2">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('admin.claims.index', ['status' => $key]) }}"
                       class="inline-flex items-center gap-2 rounded-md px-3.5 py-2 text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-indigo-600 text-white' : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>{{ $label }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] {{ $statusFilter === $key ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }}">
                            {{ $counts[$key] ?? 0 }}
                        </span>
                    </a>
                @endforeach
            </div>

            @if ($claims->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 text-center">
                    <h3 class="text-base font-medium text-gray-900">{{ __('Tidak ada klaim pada filter ini') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Belum ada pengajuan klaim dengan status yang dipilih.') }}
                    </p>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <ul class="divide-y divide-gray-100">
                        @foreach ($claims as $claim)
                            <li class="p-6 flex flex-wrap items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-claim-status-badge :status="$claim->status" />
                                        <x-report-status-badge :status="$claim->itemReport->status" />
                                    </div>

                                    <a href="{{ route('admin.claims.show', $claim) }}"
                                       class="mt-2 block truncate text-base font-semibold text-gray-900 hover:text-indigo-700">
                                        {{ $claim->itemReport->title }}
                                    </a>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ __('Pemohon: :nama (:email)', ['nama' => $claim->claimant->name, 'email' => $claim->claimant->email]) }}
                                        · {{ $claim->itemReport->location->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}
                                    </p>
                                </div>

                                <a href="{{ route('admin.claims.show', $claim) }}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                    {{ __('Periksa Klaim') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($claims->hasPages())
                    <div>
                        {{ $claims->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
