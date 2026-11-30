<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ItemReport;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingReportsCount = ItemReport::query()
            ->where('status', ReportStatus::PendingReview->value)
            ->count();

        $pendingClaimsCount = Claim::query()
            ->whereIn('status', [
                ClaimStatus::Submitted->value,
                ClaimStatus::UnderReview->value,
            ])
            ->count();

        $categoriesCount = Category::query()->count();

        $pendingReports = ItemReport::query()
            ->with(['user', 'category', 'location'])
            ->where('status', ReportStatus::PendingReview->value)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'pendingReportsCount' => $pendingReportsCount,
            'pendingClaimsCount' => $pendingClaimsCount,
            'categoriesCount' => $categoriesCount,
            'pendingReports' => $pendingReports,
        ]);
    }
}
