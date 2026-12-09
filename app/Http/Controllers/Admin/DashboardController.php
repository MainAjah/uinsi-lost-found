<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\ItemReport;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $allReportsCount = ItemReport::query()->count();

        $returnedReportsCount = ItemReport::query()
            ->where('status', ReportStatus::Returned->value)
            ->count();

        $pendingReports = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->where('status', ReportStatus::PendingReview->value)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'allReportsCount' => $allReportsCount,
            'returnedReportsCount' => $returnedReportsCount,
            'pendingReports' => $pendingReports,
        ]);
    }
}