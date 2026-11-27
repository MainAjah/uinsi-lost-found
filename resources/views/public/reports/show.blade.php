<x-public-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('public.reports.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('← Kembali ke daftar laporan') }}
            </a>
        </div>

        <article class="rounded-lg border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-800' }}">
                        {{ $report->type->label() }}
                    </span>
                    <x-report-status-badge :status="$report->status" />
                </div>

                <h1 class="text-2xl font-bold text-gray-900">{{ $report->title }}</h1>

                @if ($report->photo_path)
                    <div>
                        <img src="{{ asset('storage/'.$report->photo_path) }}"
                             alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                             class="max-h-96 w-auto rounded-md border border-gray-200 object-contain">
                    </div>
                @endif

                <dl class="grid gap-4 sm:grid-cols-3 border-y border-gray-100 py-4">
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
                    <h2 class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Deskripsi') }}</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-800">{{ $report->description }}</p>
                </div>

                <div class="rounded-md border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600">
                    {{ __('Informasi kontak pelapor dan detail ciri khusus dijaga tetap privat untuk melindungi privasi serta proses verifikasi kepemilikan.') }}
                </div>

                @if ($report->type === \App\Enums\ReportType::Found && $report->status->acceptsClaims())
                    <div class="border-t border-gray-100 pt-6">
                        @guest
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="text-sm text-gray-600">{{ __('Merasa barang ini milik Anda? Masuk untuk mengajukan klaim kepemilikan.') }}</p>
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                                    {{ __('Masuk untuk Klaim') }}
                                </a>
                            </div>
                        @else
                            @if ($report->isOwnedBy(Auth::user()))
                                <p class="text-sm text-gray-500">{{ __('Ini adalah laporan yang Anda buat sendiri.') }}</p>
                            @elseif ($existingClaim)
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-sm text-gray-700">{{ __('Anda sudah mengajukan klaim untuk barang ini.') }}</p>
                                    <a href="{{ route('claims.show', $existingClaim) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                                        {{ __('Lihat Status Klaim') }}
                                    </a>
                                </div>
                            @elseif ($report->isClaimableBy(Auth::user()))
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-sm text-gray-600">{{ __('Bukti kepemilikan Anda disimpan secara privat dan hanya dapat dilihat oleh admin.') }}</p>
                                    <a href="{{ route('reports.claims.create', $report) }}"
                                       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                                        {{ __('Ajukan Klaim Kepemilikan') }}
                                    </a>
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('Laporan ini sudah memiliki klaim yang disetujui.') }}</p>
                            @endif
                        @endguest
                    </div>
                @endif
            </div>
        </article>

        <x-report-matches :matches="$matches" />
    </div>
</x-public-layout>
