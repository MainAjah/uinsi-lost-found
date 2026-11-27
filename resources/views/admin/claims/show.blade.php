<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Verifikasi Klaim: :judul', ['judul' => $claim->itemReport->title]) }}
                </h2>
                <x-claim-status-badge :status="$claim->status" />
            </div>

            <a href="{{ route('admin.claims.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                {{ __('Kembali ke antrean klaim') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @php
                $messages = [
                    'claim-under-review' => __('Klaim ditandai Sedang Ditinjau.'),
                    'claim-needs-more-info' => __('Permintaan informasi tambahan telah dikirim ke pemohon.'),
                    'claim-approved' => __('Klaim disetujui. Klaim lain pada laporan ini (jika ada) otomatis ditolak.'),
                    'claim-rejected' => __('Klaim ditolak dengan alasan yang dicatat.'),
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

            <div class="grid gap-6 md:grid-cols-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">{{ __('Data Laporan Temuan') }}</h3>
                        <x-report-status-badge :status="$claim->itemReport->status" />
                    </div>

                    <p class="text-base font-semibold text-gray-900">{{ $claim->itemReport->title }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                    </p>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $claim->itemReport->description }}</p>

                    <div class="rounded-md border border-amber-200 bg-amber-50 p-3 text-sm">
                        <p class="text-xs font-semibold text-amber-900">{{ __('Ciri Khusus Laporan (Privat)') }}</p>
                        <p class="mt-1 text-gray-900 whitespace-pre-line">
                            {{ $claim->itemReport->private_details ?: __('Tidak ada detail privat.') }}
                        </p>
                    </div>

                    <p class="text-xs text-gray-500">
                        {{ __('Penemu/Pelapor: :nama (:email)', [
                            'nama' => $claim->itemReport->user->name,
                            'email' => $claim->itemReport->user->email,
                        ]) }}
                    </p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">{{ __('Bukti dari Pemohon') }}</h3>

                    <p class="text-sm text-gray-700">
                        <span class="font-semibold">{{ $claim->claimant->name }}</span>
                        ({{ $claim->claimant->email }})
                    </p>

                    <div>
                        <p class="text-xs font-medium text-gray-500">{{ __('Alasan Klaim') }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-800">{{ $claim->claim_reason }}</p>
                    </div>

                    <div class="rounded-md border border-amber-200 bg-amber-50 p-3 space-y-2">
                        <p class="text-xs font-semibold text-amber-900">{{ __('Bukti Kepemilikan') }}</p>
                        <p class="whitespace-pre-line text-sm text-gray-900">{{ $claim->ownership_evidence }}</p>

                        @if ($claim->evidence_file_path)
                            <div class="pt-1">
                                <a href="{{ route('claims.evidence', $claim) }}"
                                   target="_blank"
                                   class="inline-flex items-center rounded-md border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                                    {{ __('Lihat / Unduh Lampiran Bukti') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($claim->reviewed_at)
                        <div class="rounded-md border border-gray-200 bg-gray-50 p-3 text-xs text-gray-700 space-y-1">
                            <p>
                                {{ __('Ditinjau oleh :admin pada :waktu', [
                                    'admin' => $claim->reviewer?->name ?? __('Admin'),
                                    'waktu' => $claim->reviewed_at->translatedFormat('d M Y H:i'),
                                ]) }}
                            </p>
                            @if ($claim->admin_note)
                                <p><span class="font-semibold">{{ __('Catatan:') }}</span> {{ $claim->admin_note }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if ($claim->status === \App\Enums\ClaimStatus::Submitted)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Mulai Peninjauan') }}</h3>
                        <p class="text-sm text-gray-600">{{ __('Tandai klaim ini sebagai sedang ditinjau oleh admin.') }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.claims.under-review', $claim) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-md bg-amber-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-amber-700">
                            {{ __('Tandai Sedang Ditinjau') }}
                        </button>
                    </form>
                </div>
            @endif

            @if (in_array($claim->status, [\App\Enums\ClaimStatus::Submitted, \App\Enums\ClaimStatus::UnderReview], true))
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Minta Info Tambahan') }}</h3>
                        <form method="POST" action="{{ route('admin.claims.needs-more-info', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="info_admin_note" :value="__('Catatan untuk Pemohon')" />
                                <textarea id="info_admin_note" name="admin_note" rows="3" required
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm"></textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-1" />
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-orange-700">
                                {{ __('Minta Info') }}
                            </button>
                        </form>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Setujui Klaim') }}</h3>
                        <p class="mt-1 text-xs text-gray-500">
                            {{ __('Maksimal satu klaim disetujui per laporan. Klaim lain akan otomatis ditolak.') }}
                        </p>
                        <form method="POST" action="{{ route('admin.claims.approve', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="approve_admin_note" :value="__('Catatan (opsional)')" />
                                <textarea id="approve_admin_note" name="admin_note" rows="2"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm"></textarea>
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-green-700">
                                {{ __('Setujui Klaim') }}
                            </button>
                        </form>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Tolak Klaim') }}</h3>
                        <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="reject_admin_note" :value="__('Alasan Penolakan')" />
                                <textarea id="reject_admin_note" name="admin_note" rows="3" required
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm"></textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-1" />
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-red-700">
                                {{ __('Tolak Klaim') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($claim->status === \App\Enums\ClaimStatus::Approved && $claim->itemReport->status === \App\Enums\ReportStatus::Published)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-wrap items-center justify-between gap-4 border border-blue-200">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Konfirmasi Serah Terima Barang') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Klik hanya setelah barang benar-benar diserahkan kepada pemiliknya. Status laporan akan berubah menjadi Sudah Dikembalikan.') }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.return', $claim->itemReport) }}">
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
                        <h3 class="text-sm font-semibold text-gray-900">{{ __('Riwayat Aktivitas Klaim') }}</h3>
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
