<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\PublicReportFilterRequest;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Support\ReportMatchService;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function home(): View
    {
        $latestReports = ItemReport::query()
            ->publiclyVisible()
            ->with(['category', 'location'])
            ->latest('incident_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('welcome', [
            'latestReports' => $latestReports,
        ]);
    }

    public function index(PublicReportFilterRequest $request): View
    {
        $filters = $request->validated();

        $query = ItemReport::query()
            ->publiclyVisible()
            ->with(['category', 'location']);

        if (! empty($filters['q'])) {
            // `%` dan `_` adalah wildcard SQL. Escape agar pengguna yang
            // mencari teks "50%" tidak berubah menjadi "tampilkan semua".
            // `!` dipakai sebagai karakter escape karena aman di MySQL
            // maupun SQLite (backslash memiliki arti khusus di MySQL).
            $keyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim((string) $filters['q']));
            $like = "%{$keyword}%";

            $query->where(function ($sub) use ($like): void {
                $sub->whereRaw("title LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("description LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("location_detail LIKE ? ESCAPE '!'", [$like]);
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['location_id'])) {
            $query->where('location_id', (int) $filters['location_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('incident_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('incident_date', '<=', $filters['date_to']);
        }

        $reports = $query
            ->latest('incident_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.reports.index', [
            'reports' => $reports,
            'filters' => $filters,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(ItemReport $report, ReportMatchService $matcher): View
    {
        abort_unless(
            in_array($report->status, ReportStatus::publiclyVisible(), true),
            404,
        );

        $report->load(['category', 'location']);

        $existingClaim = auth()->check()
            ? $report->claims()->where('claimant_id', auth()->id())->first()
            : null;

        return view('public.reports.show', [
            'report' => $report,
            'existingClaim' => $existingClaim,
            'matches' => $matcher->recommendFor($report),
        ]);
    }
}
