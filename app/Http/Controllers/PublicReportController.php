<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Http\Requests\PublicReportFilterRequest;
use App\Models\ItemReport;
use App\Models\Location;
use App\Support\ReportMatchService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function home(PublicReportFilterRequest $request): View|RedirectResponse
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $filters = $request->validated();

        $query = ItemReport::query()->publiclyVisible();
        $this->applyFilters($query, $filters);

        $reports = fn (ReportType $type) => (clone $query)
            ->where('type', $type->value)
            ->latest('incident_date')
            ->latest('id')
            ->limit(60)
            ->get();

        return view('welcome', [
            'foundReports' => $reports(ReportType::Found),
            'lostReports' => $reports(ReportType::Lost),
            'filters' => $filters,
            'locations' => Location::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Terapkan pencarian kata kunci dan filter publik tanpa menyentuh field privat.
     *
     * Pencarian hanya mencocokkan nama barang. Merek, warna, deskripsi, dan
     * detail lain sengaja tidak ikut dicari karena hanya boleh dilihat admin.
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

            $query->whereRaw("title LIKE ? ESCAPE '!'", [$like]);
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

        return view('public.reports.show', [
            'report' => $report,
            'matches' => $matcher->recommendFor($report),
        ]);
    }
}
