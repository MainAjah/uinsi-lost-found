<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClaimModerationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'active');

        $allowedFilters = [
            'active',
            ClaimStatus::Submitted->value,
            ClaimStatus::UnderReview->value,
            ClaimStatus::NeedsMoreInfo->value,
            ClaimStatus::Approved->value,
            ClaimStatus::Rejected->value,
            'all',
        ];

        if (! in_array($statusFilter, $allowedFilters, true)) {
            $statusFilter = 'active';
        }

        $query = Claim::query()
            ->with(['itemReport.category', 'itemReport.location', 'claimant'])
            ->latest();

        if ($statusFilter === 'active') {
            $query->whereIn('status', [
                ClaimStatus::Submitted->value,
                ClaimStatus::UnderReview->value,
            ]);
        } elseif ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $claims = $query->paginate(15)->withQueryString();

        $counts = [
            'active' => Claim::whereIn('status', [
                ClaimStatus::Submitted->value,
                ClaimStatus::UnderReview->value,
            ])->count(),
            'needs_more_info' => Claim::where('status', ClaimStatus::NeedsMoreInfo->value)->count(),
            'approved' => Claim::where('status', ClaimStatus::Approved->value)->count(),
            'rejected' => Claim::where('status', ClaimStatus::Rejected->value)->count(),
            'all' => Claim::count(),
        ];

        return view('admin.claims.index', [
            'claims' => $claims,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function show(Claim $claim): View
    {
        $claim->load([
            'itemReport.category',
            'itemReport.location',
            'itemReport.user',
            'claimant',
            'reviewer',
        ]);

        $activityLogs = AdminActivityLog::query()
            ->with('actor')
            ->where('entity_type', $claim->getMorphClass())
            ->where('entity_id', $claim->getKey())
            ->latest('created_at')
            ->get();

        return view('admin.claims.show', [
            'claim' => $claim,
            'activityLogs' => $activityLogs,
        ]);
    }

    public function markUnderReview(Request $request, Claim $claim): RedirectResponse
    {
        if ($claim->status !== ClaimStatus::Submitted) {
            throw ValidationException::withMessages([
                'status' => __('Hanya klaim berstatus Diajukan yang dapat ditandai Sedang Ditinjau.'),
            ]);
        }

        $admin = $request->user();

        DB::transaction(function () use ($claim, $admin): void {
            // Kunci baris dan periksa ulang status di dalam transaksi agar
            // dua admin tidak memoderasi klaim yang sama secara bersamaan.
            $lockedClaim = Claim::query()
                ->whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedClaim->status !== ClaimStatus::Submitted) {
                throw ValidationException::withMessages([
                    'status' => __('Hanya klaim berstatus Diajukan yang dapat ditandai Sedang Ditinjau.'),
                ]);
            }

            $lockedClaim->status = ClaimStatus::UnderReview;
            $lockedClaim->reviewed_by = $admin->id;
            $lockedClaim->reviewed_at = now();
            $lockedClaim->save();

            AdminActivityLog::record($admin, 'claim.under_review', $lockedClaim, [
                'item_report_id' => $lockedClaim->item_report_id,
            ]);

            $this->notifyUser(
                $lockedClaim->claimant_id,
                __('Klaim Sedang Ditinjau'),
                __('Klaim Anda untuk ":judul" sedang ditinjau oleh admin.', ['judul' => $lockedClaim->itemReport->title]),
            );
        });

        return redirect()
            ->route('admin.claims.show', $claim)
            ->with('status', 'claim-under-review');
    }

    public function requestMoreInfo(Request $request, Claim $claim): RedirectResponse
    {
        $this->ensureCanBeModerated($claim);

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ], [
            'admin_note.required' => __('Catatan permintaan informasi tambahan wajib diisi.'),
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($claim, $admin, $validated): void {
            $lockedClaim = Claim::query()
                ->whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureCanBeModerated($lockedClaim);

            $lockedClaim->status = ClaimStatus::NeedsMoreInfo;
            $lockedClaim->admin_note = trim($validated['admin_note']);
            $lockedClaim->reviewed_by = $admin->id;
            $lockedClaim->reviewed_at = now();
            $lockedClaim->save();

            AdminActivityLog::record($admin, 'claim.needs_more_info', $lockedClaim, [
                'item_report_id' => $lockedClaim->item_report_id,
                'admin_note' => $lockedClaim->admin_note,
            ]);

            $this->notifyUser(
                $lockedClaim->claimant_id,
                __('Klaim Memerlukan Informasi Tambahan'),
                __('Admin meminta informasi tambahan untuk klaim ":judul": :catatan', [
                    'judul' => $lockedClaim->itemReport->title,
                    'catatan' => $lockedClaim->admin_note,
                ]),
            );
        });

        return redirect()
            ->route('admin.claims.show', $claim)
            ->with('status', 'claim-needs-more-info');
    }

    public function approve(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($claim, $admin, $validated): void {
            // Kunci baris laporan dan klaim untuk mencegah race condition klaim ganda disetujui (D-11).
            $report = ItemReport::query()
                ->whereKey($claim->item_report_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedClaim = Claim::query()
                ->whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($report->type !== ReportType::Found || $report->status !== ReportStatus::Published) {
                throw ValidationException::withMessages([
                    'status' => __('Laporan tidak lagi dalam status Dipublikasikan untuk disetujui klaimnya.'),
                ]);
            }

            $this->ensureCanBeModerated($lockedClaim);

            $alreadyApproved = Claim::query()
                ->where('item_report_id', $report->id)
                ->where('status', ClaimStatus::Approved->value)
                ->exists();

            if ($alreadyApproved) {
                throw ValidationException::withMessages([
                    'status' => __('Laporan ini sudah memiliki klaim yang disetujui.'),
                ]);
            }

            $lockedClaim->status = ClaimStatus::Approved;
            $lockedClaim->admin_note = isset($validated['admin_note']) && filled($validated['admin_note'])
                ? trim($validated['admin_note'])
                : null;
            $lockedClaim->reviewed_by = $admin->id;
            $lockedClaim->reviewed_at = now();
            $lockedClaim->save();

            AdminActivityLog::record($admin, 'claim.approved', $lockedClaim, [
                'item_report_id' => $report->id,
                'claimant_id' => $lockedClaim->claimant_id,
            ]);

            $this->notifyUser(
                $lockedClaim->claimant_id,
                __('Klaim Disetujui'),
                __('Klaim Anda untuk ":judul" disetujui. Silakan koordinasi serah terima barang dengan admin.', [
                    'judul' => $report->title,
                ]),
            );

            // D-11: Klaim lain pada laporan yang sama otomatis ditolak dengan catatan sistem.
            $otherClaims = Claim::query()
                ->where('item_report_id', $report->id)
                ->whereKeyNot($lockedClaim->id)
                ->where('status', '!=', ClaimStatus::Rejected->value)
                ->get();

            foreach ($otherClaims as $otherClaim) {
                $otherClaim->status = ClaimStatus::Rejected;
                $otherClaim->admin_note = __('Ditolak otomatis oleh sistem karena klaim lain untuk laporan ini telah disetujui.');
                $otherClaim->reviewed_by = $admin->id;
                $otherClaim->reviewed_at = now();
                $otherClaim->save();

                AdminActivityLog::record($admin, 'claim.auto_rejected', $otherClaim, [
                    'item_report_id' => $report->id,
                    'approved_claim_id' => $lockedClaim->id,
                ]);

                $this->notifyUser(
                    $otherClaim->claimant_id,
                    __('Klaim Ditolak'),
                    __('Klaim Anda untuk ":judul" ditolak karena klaim lain telah disetujui.', [
                        'judul' => $report->title,
                    ]),
                );
            }
        });

        return redirect()
            ->route('admin.claims.show', $claim)
            ->with('status', 'claim-approved');
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        $this->ensureCanBeModerated($claim);

        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ], [
            'admin_note.required' => __('Alasan penolakan klaim wajib diisi.'),
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($claim, $admin, $validated): void {
            // Periksa ulang di dalam transaksi: klaim bisa saja baru saja
            // disetujui admin lain setelah pengecekan di luar transaksi.
            $lockedClaim = Claim::query()
                ->whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureCanBeModerated($lockedClaim);

            $lockedClaim->status = ClaimStatus::Rejected;
            $lockedClaim->admin_note = trim($validated['admin_note']);
            $lockedClaim->reviewed_by = $admin->id;
            $lockedClaim->reviewed_at = now();
            $lockedClaim->save();

            AdminActivityLog::record($admin, 'claim.rejected', $lockedClaim, [
                'item_report_id' => $lockedClaim->item_report_id,
                'admin_note' => $lockedClaim->admin_note,
            ]);

            $this->notifyUser(
                $lockedClaim->claimant_id,
                __('Klaim Ditolak'),
                __('Klaim Anda untuk ":judul" ditolak: :alasan', [
                    'judul' => $lockedClaim->itemReport->title,
                    'alasan' => $lockedClaim->admin_note,
                ]),
            );
        });

        return redirect()
            ->route('admin.claims.show', $claim)
            ->with('status', 'claim-rejected');
    }

    private function ensureCanBeModerated(Claim $claim): void
    {
        if (! in_array($claim->status, [ClaimStatus::Submitted, ClaimStatus::UnderReview], true)) {
            throw ValidationException::withMessages([
                'status' => __('Klaim pada status saat ini tidak dapat dimoderasi.'),
            ]);
        }
    }

    private function notifyUser(int $userId, string $title, string $body): void
    {
        Notification::forceCreate([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
        ]);
    }
}
