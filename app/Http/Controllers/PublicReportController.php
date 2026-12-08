<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\PublicReportFilterRequest;
use App\Models\ItemReport;
use App\Models\Location;
use App\Support\ReportMatchService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function home(PublicReportFilterRequest $request): View
    {
        $filters = $request->validated();

        $query = ItemReport::query()
            ->publiclyVisible()
            ->with(['category', 'location']);

        $this->applyFilters($query, $filters);

        $latestReports = $query
            ->latest('incident_date')
            ->latest('id')
            ->paginate(9)
            ->withQueryString()
            ->fragment('laporan-terbaru');

        return view('welcome', [
            'latestReports' => $latestReports,
            'filters' => $filters,
            'locations' => Location::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Terapkan pencarian kata kunci dan filter publik tanpa menyentuh field privat.
     *
     * @param  Builder<ItemReport>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyFilters(Builder $query, array $filters): void
    {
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

        if (! empty($filters['date'])) {
            $query->whereDate('incident_date', $filters['date']);
        }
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
