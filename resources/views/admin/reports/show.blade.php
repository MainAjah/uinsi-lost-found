<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Tinjau Laporan: :judul', ['judul' => $report->title]) }}
                </h2>
                <x-report-status-badge :status="$report->status" />
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                    {{ $report->type->label() }}
                </span>
            </div>

            <a href="{{ route('admin.reports.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke antrean moderasi') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @php
                $messages = [
                    'report-approved' => __('Laporan disetujui dan sekarang berstatus Dipublikasikan.'),
                    'report-rejected' => __('Laporan ditolak dengan alasan yang telah dicatat.'),
                    'report-returned' => __('Serah terima barang berhasil dikonfirmasi. Status laporan sekarang Sudah Dikembalikan.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($errors->has('status'))
                <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ $errors->first('status') }}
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

                    <div class="rounded-md border border-amber-200 bg-amber-50 p-4 space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-900">
                            {{ __('Informasi Privat Pelapor (Khusus Admin)') }}
                        </h3>

                        <dl class="grid gap-3 sm:grid-cols-2 text-sm">
                            <div>
                                <dt class="text-xs text-amber-800">{{ __('Nama Pelapor') }}</dt>
                                <dd class="font-medium text-gray-900">{{ $report->user->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-amber-800">{{ __('Email') }}</dt>
                                <dd class="font-medium text-gray-900">{{ $report->user->email }}</dd>
                            </div>
                        </dl>

                        <div class="border-t border-amber-200 pt-3">
                            <p class="text-xs font-medium text-amber-900">{{ __('Ciri Khusus / Detail Privat') }}</p>
                            @if ($report->private_details)
                                <p class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $report->private_details }}</p>
                            @else
                                <p class="mt-1 text-sm italic text-gray-500">{{ __('Tidak ada detail privat yang dicantumkan.') }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($report->reviewed_at)
                        <div class="rounded-md border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700 space-y-1">
                            <p>
                                {{ __('Ditinjau oleh :admin pada :waktu', [
                                    'admin' => $report->reviewer?->name ?? __('Admin'),
                                    'waktu' => $report->reviewed_at->translatedFormat('d M Y H:i'),
                                ]) }}
                            </p>
                            @if ($report->rejection_reason)
                                <p class="text-red-700">
                                    <span class="font-semibold">{{ __('Alasan penolakan:') }}</span>
                                    {{ $report->rejection_reason }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if ($report->status === \App\Enums\ReportStatus::PendingReview)
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Setujui Laporan') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Laporan yang disetujui akan berstatus Dipublikasikan dan tampil pada halaman publik.') }}
                        </p>

                        <form method="POST" action="{{ route('admin.reports.approve', $report) }}" class="mt-4">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                {{ __('Setujui & Publikasikan') }}
                            </button>
                        </form>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Tolak Laporan') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Alasan penolakan wajib diisi agar pelapor mengetahui kekurangannya.') }}
                        </p>

                        <form method="POST" action="{{ route('admin.reports.reject', $report) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="rejection_reason" :value="__('Alasan Penolakan')" />
                                <textarea id="rejection_reason"
                                          name="rejection_reason"
                                          rows="3"
                                          required
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                                          placeholder="{{ __('Contoh: Deskripsi barang belum jelas atau mengandung data sensitif.') }}">{{ old('rejection_reason') }}</textarea>
                                <x-input-error :messages="$errors->get('rejection_reason')" class="mt-2" />
                            </div>

                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                {{ __('Tolak Laporan') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @php
                $approvedClaim = $report->claims->firstWhere('status', \App\Enums\ClaimStatus::Approved);
            @endphp

            @if ($approvedClaim && $report->status === \App\Enums\ReportStatus::Published)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-wrap items-center justify-between gap-4 border border-blue-200">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Konfirmasi Serah Terima Barang') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Klaim oleh :nama sudah disetujui. Konfirmasi jika barang telah diserahkan.', ['nama' => $approvedClaim->claimant->name]) }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.return', $report) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-blue-700">
                            {{ __('Tandai Sudah Dikembalikan') }}
                        </button>
                    </form>
                </div>
            @endif

            @if ($activityLogs->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h3 class="text-sm font-semibold text-gray-900">{{ __('Riwayat Aktivitas Admin') }}</h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach ($activityLogs as $log)
                            <li class="px-6 py-3 text-sm text-gray-700 flex flex-wrap items-center justify-between gap-2">
                                <span>
                                    <span class="font-medium">{{ $log->actor?->name ?? __('Admin') }}</span>
                                    — <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $log->action }}</code>
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $log->created_at->translatedFormat('d M Y H:i') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
