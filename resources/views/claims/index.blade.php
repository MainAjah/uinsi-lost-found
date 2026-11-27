<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Klaim Saya') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Daftar klaim kepemilikan barang temuan yang pernah Anda ajukan.') }}
                </p>
            </div>

            <a href="{{ route('public.reports.index', ['type' => 'found']) }}"
               class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                {{ __('Cari Barang Temuan') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($claims->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 text-center">
                    <h3 class="text-base font-medium text-gray-900">{{ __('Belum ada klaim') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Anda belum mengajukan klaim untuk barang temuan apa pun.') }}
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('public.reports.index', ['type' => 'found']) }}"
                           class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                            {{ __('Lihat Barang Temuan') }}
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <ul class="divide-y divide-gray-100">
                        @foreach ($claims as $claim)
                            <li class="p-6 flex flex-wrap items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-claim-status-badge :status="$claim->status" />
                                        <span class="text-xs text-gray-400">
                                            {{ __('Diajukan :waktu', ['waktu' => $claim->created_at->translatedFormat('d M Y H:i')]) }}
                                        </span>
                                    </div>

                                    <a href="{{ route('claims.show', $claim) }}"
                                       class="mt-2 block truncate text-base font-semibold text-gray-900 hover:text-indigo-700">
                                        {{ $claim->itemReport->title }}
                                    </a>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('claims.show', $claim) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                        {{ __('Detail Klaim') }}
                                    </a>

                                    @if ($claim->status === \App\Enums\ClaimStatus::NeedsMoreInfo)
                                        <a href="{{ route('claims.edit', $claim) }}"
                                           class="inline-flex items-center rounded-md bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-orange-700">
                                            {{ __('Lengkapi Bukti') }}
                                        </a>
                                    @endif
                                </div>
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
