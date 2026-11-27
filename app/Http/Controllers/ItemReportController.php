<?php

namespace App\Http\Controllers;

use App\Enums\ReportType;
use App\Http\Requests\StoreItemReportRequest;
use App\Http\Requests\UpdateItemReportRequest;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Support\ReportMatchService;
use App\Support\ReportPhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = $request->user()
            ->itemReports()
            ->with(['category', 'location'])
            ->latest()
            ->paginate(10);

        return view('reports.index', [
            'reports' => $reports,
        ]);
    }

    public function create(Request $request): View
    {
        $type = ReportType::tryFrom((string) $request->query('type')) ?? ReportType::Lost;

        return view('reports.create', [
            'defaultType' => $type,
            'categories' => $this->activeCategories(),
            'locations' => $this->activeLocations(),
        ]);
    }

    public function store(StoreItemReportRequest $request, ReportPhotoService $photos): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photo'], $data['remove_photo']);

        if ($photo = $request->file('photo')) {
            $data['photo_path'] = $photos->store($photo);
        }

        $report = $request->user()->itemReports()->create($data);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'report-created');
    }

    public function show(ItemReport $report, ReportMatchService $matcher): View
    {
        $this->authorize('view', $report);

        $report->load(['category', 'location', 'reviewer']);

        return view('reports.show', [
            'report' => $report,
            'matches' => $matcher->recommendFor($report),
        ]);
    }

    public function edit(ItemReport $report): View
    {
        $this->authorize('update', $report);

        return view('reports.edit', [
            'report' => $report,
            'categories' => $this->activeCategories(),
            'locations' => $this->activeLocations(),
        ]);
    }

    public function update(
        UpdateItemReportRequest $request,
        ItemReport $report,
        ReportPhotoService $photos,
    ): RedirectResponse {
        $this->authorize('update', $report);

        $data = $request->validated();
        unset($data['photo'], $data['remove_photo']);

        if ($newPhoto = $request->file('photo')) {
            $newPath = $photos->store($newPhoto);
            $photos->delete($report->photo_path);
            $data['photo_path'] = $newPath;
        } elseif ($request->boolean('remove_photo')) {
            $photos->delete($report->photo_path);
            $data['photo_path'] = null;
        }

        $report->update($data);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'report-updated');
    }

    public function destroy(ItemReport $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('status', 'report-deleted');
    }

    /**
     * Kategori nonaktif tidak boleh dipilih pada form (D-12).
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Category>
     */
    private function activeCategories()
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Location>
     */
    private function activeLocations()
    {
        return Location::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
