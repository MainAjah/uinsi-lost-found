<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\ItemReport;
use App\Models\Notification;
use App\Support\ReportMatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ItemReportModerationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $allowedFilters = [
            'all',
            ReportStatus::PendingReview->value,
            ReportStatus::Published->value,
            ReportStatus::Rejected->value,
        ];

        if (! in_array($statusFilter, $allowedFilters, true)) {
            $statusFilter = 'all';
        }

        $query = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->latest();

        if ($statusFilter === 'all') {
            // Barang yang sudah dikembalikan dipindah ke halaman Riwayat.
            $query->where('status', '!=', ReportStatus::Returned->value);
        } else {
            $query->where('status', $statusFilter);
        }

        $reports = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => ItemReport::where('status', '!=', ReportStatus::Returned->value)->count(),
            'pending_review' => ItemReport::where('status', ReportStatus::PendingReview->value)->count(),
            'published' => ItemReport::where('status', ReportStatus::Published->value)->count(),
            'rejected' => ItemReport::where('status', ReportStatus::Rejected->value)->count(),
        ];

        return view('admin.reports.index', [
            'reports' => $reports,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function history(): View
    {
        $reports = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->where('status', ReportStatus::Returned->value)
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.reports.history', [
            'reports' => $reports,
        ]);
    }

    public function show(ItemReport $report): View
    {
        $report->load(['user', 'category', 'location', 'reviewer']);

        $activityLogs = AdminActivityLog::query()
            ->with('actor')
            ->where('entity_type', $report->getMorphClass())
            ->where('entity_id', $report->getKey())
            ->latest('created_at')
            ->get();

        return view('admin.reports.show', [
            'report' => $report,
            'activityLogs' => $activityLogs,
        ]);
    }

    public function approve(Request $request, ItemReport $report): RedirectResponse
    {
        $admin = $request->user();

        DB::transaction(function () use ($report, $admin): void {
            // Kunci baris dan periksa ulang di dalam transaksi agar dua admin
            // tidak menyetujui/menolak laporan yang sama secara bersamaan.
            $lockedReport = ItemReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensurePendingReview($lockedReport);

            $lockedReport->status = ReportStatus::Published;
            $lockedReport->rejection_reason = null;
            $lockedReport->reviewed_by = $admin->id;
            $lockedReport->reviewed_at = now();
            $lockedReport->save();

            AdminActivityLog::record($admin, 'report.approved', $lockedReport, [
                'title' => $lockedReport->title,
                'type' => $lockedReport->type->value,
            ]);

            Notification::forceCreate([
                'user_id' => $lockedReport->user_id,
                'title' => __('Laporan Dikonfirmasi'),
                'body' => __('Laporan ":judul" telah dikonfirmasi admin dan sekarang tampil di beranda.', ['judul' => $lockedReport->title]),
            ]);
        });

        $this->notifyMatches($report->fresh());

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('status', 'report-approved');
    }

    public function reject(Request $request, ItemReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => __('Alasan penolakan wajib diisi.'),
        ]);

        $admin = $request->user();

        DB::transaction(function () use ($report, $admin, $validated): void {
            $lockedReport = ItemReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensurePendingReview($lockedReport);

            $lockedReport->status = ReportStatus::Rejected;
            $lockedReport->rejection_reason = trim($validated['rejection_reason']);
            $lockedReport->reviewed_by = $admin->id;
            $lockedReport->reviewed_at = now();
            $lockedReport->save();

            AdminActivityLog::record($admin, 'report.rejected', $lockedReport, [
                'title' => $lockedReport->title,
                'type' => $lockedReport->type->value,
                'rejection_reason' => $lockedReport->rejection_reason,
            ]);
        });

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('status', 'report-rejected');
    }

    public function markReturned(Request $request, ItemReport $report): RedirectResponse
    {
        $admin = $request->user();

        DB::transaction(function () use ($report, $admin): void {
            $lockedReport = ItemReport::query()
                ->whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReport->type !== ReportType::Found || $lockedReport->status !== ReportStatus::Published) {
                throw ValidationException::withMessages([
                    'status' => __('Hanya laporan barang ditemukan berstatus Dipublikasikan yang dapat ditandai sudah dikembalikan.'),
                ]);
            }

            $lockedReport->status = ReportStatus::Returned;
            $lockedReport->save();

            AdminActivityLog::record($admin, 'report.returned', $lockedReport, [
                'title' => $lockedReport->title,
                'type' => $lockedReport->type->value,
            ]);
        });

        return redirect()
            ->route('admin.history')
            ->with('status', 'report-returned');
    }

    public function destroy(Request $request, ItemReport $report): RedirectResponse
    {
        $admin = $request->user();

        DB::transaction(function () use ($report, $admin): void {
            AdminActivityLog::record($admin, 'report.deleted', $report, [
                'title' => $report->title,
                'type' => $report->type->value,
            ]);

            $report->delete();
        });

        return redirect()
            ->route('admin.reports.index')
            ->with('status', 'report-deleted');
    }

    /**
     * Kirim notifikasi ke pemilik barang hilang jika ada barang temuan
     * dari mahasiswa lain yang cocok (kategori harus sama).
     */
    private function notifyMatches(ItemReport $report): void
    {
        $matches = app(ReportMatchService::class)
            ->recommendFor($report)
            ->filter(fn (array $match): bool => $match['report']->user_id !== $report->user_id);

        foreach ($matches as $match) {
            $candidate = $match['report'];

            // Pasangkan: siapa yang kehilangan dan barang temuan mana yang cocok.
            [$lost, $found] = $report->type === ReportType::Lost
                ? [$report, $candidate]
                : [$candidate, $report];

            Notification::forceCreate([
                'user_id' => $lost->user_id,
                'title' => __('Ada Barang yang Cocok'),
                'body' => __('Barang ":temuan" yang ditemukan mahasiswa lain cocok dengan laporan kehilangan ":hilang" milikmu. Silakan datang ke pusat barang untuk memastikan.', [
                    'temuan' => $found->title,
                    'hilang' => $lost->title,
                ]),
            ]);
        }
    }

    private function ensurePendingReview(ItemReport $report): void
    {
        if ($report->status !== ReportStatus::PendingReview) {
            throw ValidationException::withMessages([
                'status' => __('Hanya laporan berstatus Menunggu Review yang dapat dimoderasi.'),
            ]);
        }
    }
}