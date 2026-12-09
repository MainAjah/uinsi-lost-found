<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ItemReport;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingReportsCount = ItemReport::query()
            ->where('status', ReportStatus::PendingReview->value)
            ->count();

        $categoriesCount = Category::query()->count();

        $overdueReportsCount = ItemReport::query()->overdue()->count();

        $pendingReports = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->where('status', ReportStatus::PendingReview->value)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'pendingReportsCount' => $pendingReportsCount,
            'categoriesCount' => $categoriesCount,
            'overdueReportsCount' => $overdueReportsCount,
            'pendingReports' => $pendingReports,
        ]);
    }
}
