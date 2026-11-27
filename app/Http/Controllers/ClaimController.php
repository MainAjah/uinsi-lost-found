<?php

namespace App\Http\Controllers;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Http\Requests\StoreClaimRequest;
use App\Http\Requests\UpdateClaimRequest;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\User;
use App\Support\ClaimEvidenceService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $claims = $request->user()
            ->claims()
            ->with(['itemReport.category', 'itemReport.location'])
            ->latest()
            ->paginate(10);

        return view('claims.index', [
            'claims' => $claims,
        ]);
    }

    public function create(Request $request, ItemReport $report): View
    {
        $this->ensureReportCanBeClaimed($report, $request->user());

        $report->load(['category', 'location']);

        return view('claims.create', [
            'report' => $report,
        ]);
    }

    public function store(
        StoreClaimRequest $request,
        ItemReport $report,
        ClaimEvidenceService $evidenceService,
    ): RedirectResponse {
        $this->ensureReportCanBeClaimed($report, $request->user());

        $validated = $request->validated();
        $evidencePath = null;

        if ($file = $request->file('evidence_file')) {
            $evidencePath = $evidenceService->store($file);
        }

        $claim = new Claim;
        $claim->item_report_id = $report->id;
        $claim->claimant_id = $request->user()->id;
        $claim->claim_reason = $validated['claim_reason'];
        $claim->ownership_evidence = $validated['ownership_evidence'];
        $claim->evidence_file_path = $evidencePath;
        $claim->status = ClaimStatus::Submitted;

        try {
            $claim->save();
        } catch (QueryException $exception) {
            // Dua permintaan bersamaan dapat lolos pengecekan di atas lalu
            // bertabrakan pada unique index (item_report_id, claimant_id).
            // Jangan biarkan menjadi error 500 dan jangan tinggalkan berkas
            // bukti yatim di disk privat.
            $evidenceService->delete($evidencePath);

            if ((string) $exception->getCode() === '23000') {
                throw ValidationException::withMessages([
                    'claim' => __('Anda sudah pernah mengajukan klaim untuk laporan ini.'),
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('claims.show', $claim)
            ->with('status', 'claim-submitted');
    }

    public function show(Claim $claim): View
    {
        $this->authorize('view', $claim);

        $claim->load(['itemReport.category', 'itemReport.location', 'claimant', 'reviewer']);

        return view('claims.show', [
            'claim' => $claim,
        ]);
    }

    public function edit(Claim $claim): View
    {
        $this->authorize('update', $claim);

        $claim->load(['itemReport.category', 'itemReport.location']);

        return view('claims.edit', [
            'claim' => $claim,
        ]);
    }

    public function update(
        UpdateClaimRequest $request,
        Claim $claim,
        ClaimEvidenceService $evidenceService,
    ): RedirectResponse {
        $this->authorize('update', $claim);

        $validated = $request->validated();

        if ($newFile = $request->file('evidence_file')) {
            $newPath = $evidenceService->store($newFile);
            $evidenceService->delete($claim->evidence_file_path);
            $claim->evidence_file_path = $newPath;
        }

        $claim->claim_reason = $validated['claim_reason'];
        $claim->ownership_evidence = $validated['ownership_evidence'];
        $claim->status = ClaimStatus::UnderReview;
        $claim->save();

        return redirect()
            ->route('claims.show', $claim)
            ->with('status', 'claim-updated');
    }

    public function evidence(Claim $claim): StreamedResponse
    {
        $this->authorize('view', $claim);

        $disk = Storage::disk('local');

        abort_if(
            $claim->evidence_file_path === null || ! $disk->exists($claim->evidence_file_path),
            404,
        );

        $mimeType = $disk->mimeType($claim->evidence_file_path) ?: 'application/octet-stream';

        return $disk->response(
            $claim->evidence_file_path,
            null,
            [
                // Cegah browser menebak tipe berkas lain dari isi upload.
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox",
            ],
            // PDF tidak ditampilkan inline agar tidak menjadi dokumen aktif
            // di origin aplikasi; gambar tetap inline agar mudah diperiksa.
            $mimeType === 'application/pdf' ? 'attachment' : 'inline',
        );
    }

    private function ensureReportCanBeClaimed(ItemReport $report, User $user): void
    {
        abort_unless(
            in_array($report->status, ReportStatus::publiclyVisible(), true),
            404,
        );

        if ($report->isOwnedBy($user)) {
            abort(403, __('Anda tidak dapat mengajukan klaim untuk laporan milik Anda sendiri.'));
        }

        if ($report->type !== ReportType::Found) {
            throw ValidationException::withMessages([
                'claim' => __('Klaim hanya dapat diajukan untuk laporan barang ditemukan.'),
            ]);
        }

        if (! $report->status->acceptsClaims()) {
            throw ValidationException::withMessages([
                'claim' => __('Laporan ini tidak lagi menerima klaim baru.'),
            ]);
        }

        if ($report->claims()->where('status', ClaimStatus::Approved->value)->exists()) {
            throw ValidationException::withMessages([
                'claim' => __('Laporan ini sudah memiliki klaim yang disetujui.'),
            ]);
        }

        if ($report->claims()->where('claimant_id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'claim' => __('Anda sudah pernah mengajukan klaim untuk laporan ini.'),
            ]);
        }
    }
}
