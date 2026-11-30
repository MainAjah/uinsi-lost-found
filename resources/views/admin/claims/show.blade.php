<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="eyebrow">{{ __('Moderasi klaim') }}</span>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h2 class="font-display text-2xl tracking-tight text-stone-900">
                        {{ __('Verifikasi: :judul', ['judul' => $claim->itemReport->title]) }}
                    </h2>
                    <x-claim-status-badge :status="$claim->status" />
                </div>
            </div>

            <a href="{{ route('admin.claims.index') }}" class="btn btn-secondary btn-sm">
                {{ __('Kembali ke antrean klaim') }}
            </a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-6">

            @php
                $messages = [
                    'claim-under-review' => __('Klaim ditandai Sedang Ditinjau.'),
                    'claim-needs-more-info' => __('Permintaan informasi tambahan telah dikirim ke pemohon.'),
                    'claim-approved' => __('Klaim disetujui. Klaim lain pada laporan ini (jika ada) otomatis ditolak.'),
                    'claim-rejected' => __('Klaim ditolak dengan alasan yang dicatat.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($errors->has('status'))
                <div class="notice notice-danger">
                    {{ $errors->first('status') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                <div class="card space-y-4 p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Data Laporan Temuan') }}</h3>
                        <x-report-status-badge :status="$claim->itemReport->status" />
                    </div>

                    <p class="font-display text-lg font-semibold text-stone-900">{{ $claim->itemReport->title }}</p>
                    <p class="text-sm text-stone-600">
                        {{ $claim->itemReport->category->name }} · {{ $claim->itemReport->location->name }}
                    </p>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $claim->itemReport->description }}</p>

                    <div class="rounded-xl border border-amber-200/80 bg-amber-50/70 p-3.5 text-sm">
                        <p class="text-xs font-semibold text-amber-900">{{ __('Ciri Khusus Laporan (Privat)') }}</p>
                        <p class="mt-1 whitespace-pre-line text-stone-900">
                            {{ $claim->itemReport->private_details ?: __('Tidak ada detail privat.') }}
                        </p>
                    </div>

                    <p class="text-xs text-stone-500">
                        {{ __('Penemu/Pelapor: :nama (:email)', [
                            'nama' => $claim->itemReport->user->name,
                            'email' => $claim->itemReport->user->email,
                        ]) }}
                    </p>
                </div>

                <div class="card space-y-4 p-6">
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-500">{{ __('Bukti dari Pemohon') }}</h3>

                    <p class="text-sm text-stone-700">
                        <span class="font-semibold text-stone-900">{{ $claim->claimant->name }}</span>
                        ({{ $claim->claimant->email }})
                    </p>

                    <div>
                        <p class="text-xs font-medium text-stone-500">{{ __('Alasan Klaim') }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-stone-800">{{ $claim->claim_reason }}</p>
                    </div>

                    <div class="space-y-2 rounded-xl border border-amber-200/80 bg-amber-50/70 p-3.5">
                        <p class="text-xs font-semibold text-amber-900">{{ __('Bukti Kepemilikan') }}</p>
                        <p class="whitespace-pre-line text-sm leading-relaxed text-stone-900">{{ $claim->ownership_evidence }}</p>

                        @if ($claim->evidence_file_path)
                            <div class="pt-1">
                                <a href="{{ route('claims.evidence', $claim) }}"
                                   target="_blank"
                                   class="btn btn-secondary btn-sm">
                                    {{ __('Lihat / Unduh Lampiran Bukti') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($claim->reviewed_at)
                        <div class="space-y-1 rounded-xl border border-stone-200/70 bg-cream-50/80 p-3.5 text-xs text-stone-700">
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
                <div class="card flex flex-wrap items-center justify-between gap-4 p-6">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Mulai Peninjauan') }}</h3>
                        <p class="mt-1 text-sm text-stone-600">{{ __('Tandai klaim ini sebagai sedang ditinjau oleh admin.') }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.claims.under-review', $claim) }}">
                        @csrf
                        <button type="submit" class="btn bg-amber-600 text-white hover:bg-amber-700">
                            {{ __('Tandai Sedang Ditinjau') }}
                        </button>
                    </form>
                </div>
            @endif

            @if (in_array($claim->status, [\App\Enums\ClaimStatus::Submitted, \App\Enums\ClaimStatus::UnderReview], true))
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="card p-6">
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Minta Info Tambahan') }}</h3>
                        <form method="POST" action="{{ route('admin.claims.needs-more-info', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="info_admin_note" :value="__('Catatan untuk Pemohon')" />
                                <textarea id="info_admin_note" name="admin_note" rows="3" required
                                          class="field focus:border-amber-400 focus:ring-amber-200"></textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-1" />
                            </div>
                            <button type="submit" class="btn w-full bg-amber-600 text-white hover:bg-amber-700">
                                {{ __('Minta Info') }}
                            </button>
                        </form>
                    </div>

                    <div class="card p-6">
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Setujui Klaim') }}</h3>
                        <p class="mt-1 text-xs text-stone-500">
                            {{ __('Maksimal satu klaim disetujui per laporan. Klaim lain akan otomatis ditolak.') }}
                        </p>
                        <form method="POST" action="{{ route('admin.claims.approve', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="approve_admin_note" :value="__('Catatan (opsional)')" />
                                <textarea id="approve_admin_note" name="admin_note" rows="2"
                                          class="field focus:border-sage-400 focus:ring-sage-200"></textarea>
                            </div>
                            <button type="submit" class="btn w-full bg-sage-600 text-white hover:bg-sage-700">
                                {{ __('Setujui Klaim') }}
                            </button>
                        </form>
                    </div>

                    <div class="card p-6">
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Tolak Klaim') }}</h3>
                        <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="reject_admin_note" :value="__('Alasan Penolakan')" />
                                <textarea id="reject_admin_note" name="admin_note" rows="3" required
                                          class="field focus:border-rose-400 focus:ring-rose-200"></textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-1" />
                            </div>
                            <button type="submit" class="btn w-full bg-rose-600 text-white hover:bg-rose-700">
                                {{ __('Tolak Klaim') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($claim->status === \App\Enums\ClaimStatus::Approved && $claim->itemReport->status === \App\Enums\ReportStatus::Published)
                <div class="card flex flex-wrap items-center justify-between gap-4 border-sky-200/80 p-6">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Konfirmasi Serah Terima Barang') }}</h3>
                        <p class="mt-1 text-sm text-stone-600">
                            {{ __('Klik hanya setelah barang benar-benar diserahkan kepada pemiliknya. Status laporan akan berubah menjadi Sudah Dikembalikan.') }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.return', $claim->itemReport) }}">
                        @csrf
                        <button type="submit" class="btn bg-sky-600 text-white hover:bg-sky-700">
                            {{ __('Tandai Sudah Dikembalikan') }}
                        </button>
                    </form>
                </div>
            @endif

            @if ($activityLogs->isNotEmpty())
                <div class="card overflow-hidden">
                    <div class="border-b border-stone-100 px-6 py-4">
                        <h3 class="text-sm font-semibold text-stone-900">{{ __('Riwayat Aktivitas Klaim') }}</h3>
                    </div>
                    <ul class="divide-y divide-stone-100">
                        @foreach ($activityLogs as $log)
                            <li class="flex flex-wrap items-center justify-between gap-2 px-6 py-3 text-sm text-stone-700">
                                <span>
                                    <span class="font-medium">{{ $log->actor?->name ?? __('Admin') }}</span>
                                    — <code class="rounded bg-cream-100 px-1.5 py-0.5 text-xs">{{ $log->action }}</code>
                                </span>
                                <span class="text-xs text-stone-400">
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
