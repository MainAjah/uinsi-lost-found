<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\ItemReport;
use App\Models\Notification;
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
            ReportStatus::Returned->value,
            ReportStatus::Rejected->value,
            'overdue',
        ];

        if (! in_array($statusFilter, $allowedFilters, true)) {
            $statusFilter = 'all';
        }

        $query = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->latest();

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        } elseif ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $reports = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => ItemReport::count(),
            'pending_review' => ItemReport::where('status', ReportStatus::PendingReview->value)->count(),
            'published' => ItemReport::where('status', ReportStatus::Published->value)->count(),
            'returned' => ItemReport::where('status', ReportStatus::Returned->value)->count(),
            'rejected' => ItemReport::where('status', ReportStatus::Rejected->value)->count(),
        ];

        return view('admin.reports.index', [
            'reports' => $reports,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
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
                'title' => __('Laporan Dipublikasikan'),
                'body' => __('Laporan ":judul" telah disetujui admin dan sekarang tampil di halaman publik.', ['judul' => $lockedReport->title]),
            ]);
        });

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

            Notification::forceCreate([
                'user_id' => $lockedReport->user_id,
                'title' => __('Laporan Ditolak'),
                'body' => __('Laporan ":judul" ditolak admin: :alasan', [
                    'judul' => $lockedReport->title,
                    'alasan' => $lockedReport->rejection_reason,
                ]),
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

            Notification::forceCreate([
                'user_id' => $lockedReport->user_id,
                'title' => __('Barang Telah Dikembalikan'),
                'body' => __('Serah terima barang ":judul" telah dikonfirmasi admin.', ['judul' => $lockedReport->title]),
            ]);
        });

            return redirect()
            ->route('admin.reports.index', ['status' => ReportStatus::Returned->value])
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

            Notification::forceCreate([
                'user_id' => $report->user_id,
                'title' => __('Laporan Dihapus'),
                'body' => __('Laporan ":judul" telah dihapus oleh admin.', ['judul' => $report->title]),
            ]);

            $report->delete();
        });

        return redirect()
            ->route('admin.reports.index')
            ->with('status', 'report-deleted');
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
