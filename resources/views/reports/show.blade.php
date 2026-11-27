<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $report->title }}
                </h2>
                <x-report-status-badge :status="$report->status" />
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                    {{ $report->type->label() }}
                </span>
            </div>

            <a href="{{ route('reports.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke laporan saya') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @php
                $messages = [
                    'report-created' => __('Laporan berhasil dikirim dan sedang menunggu review admin.'),
                    'report-updated' => __('Perubahan laporan berhasil disimpan dan tetap menunggu review admin.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                <div class="rounded-md border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                    {{ __('Laporan ini sedang menunggu review admin dan belum ditampilkan di halaman publik.') }}
                </div>
            @endif

            @if ($report->status === \App\Enums\ReportStatus::Rejected && $report->rejection_reason)
                <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-semibold">{{ __('Alasan Penolakan Admin:') }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $report->rejection_reason }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    @if ($report->photo_path)
                        <div>
                            <img src="{{ asset('storage/'.$report->photo_path) }}"
                                 alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                                 class="max-h-80 w-auto rounded-md border border-gray-200 object-contain">
                        </div>
                    @endif

                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Jenis Laporan') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $report->type->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Kategori') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $report->category->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Lokasi') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $report->location->name }}
                                @if ($report->location_detail)
                                    ({{ $report->location_detail }})
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Tanggal Kejadian') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $report->incident_date->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>

                    <div>
                        <h3 class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Deskripsi Publik') }}</h3>
                        <p class="mt-2 whitespace-pre-line text-sm text-gray-800">{{ $report->description }}</p>
                    </div>

                    <div class="rounded-md border border-amber-200 bg-amber-50 p-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-900">
                            {{ __('Ciri Khusus / Detail Privat') }}
                        </h3>
                        <p class="mt-1 text-xs text-amber-800">
                            {{ __('Hanya Anda dan admin yang dapat melihat bagian ini. Tidak pernah ditampilkan di halaman publik.') }}
                        </p>
                        @if ($report->private_details)
                            <p class="mt-2 whitespace-pre-line text-sm text-gray-900">{{ $report->private_details }}</p>
                        @else
                            <p class="mt-2 text-sm italic text-gray-500">{{ __('Tidak ada detail privat yang dicantumkan.') }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 pt-4 text-xs text-gray-500">
                        <div>
                            <span>{{ __('Dibuat :waktu', ['waktu' => $report->created_at->translatedFormat('d M Y H:i')]) }}</span>
                            @if ($report->reviewed_at)
                                · <span>{{ __('Ditinjau :waktu', ['waktu' => $report->reviewed_at->translatedFormat('d M Y H:i')]) }}</span>
                            @endif
                        </div>

                        @if ($report->isOwnedBy(Auth::user()) && $report->status === \App\Enums\ReportStatus::PendingReview)
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('reports.edit', $report) }}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                    {{ __('Ubah Laporan') }}
                                </a>

                                <form method="POST" action="{{ route('reports.destroy', $report) }}"
                                      onsubmit="return confirm('{{ __('Hapus laporan ini? Laporan akan dihapus dari daftar Anda.') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                                        {{ __('Hapus Laporan') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-report-matches :matches="$matches" />

        </div>
    </div>
</x-app-layout>
