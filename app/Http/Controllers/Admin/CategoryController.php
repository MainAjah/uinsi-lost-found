<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            // Hitung juga laporan yang sudah di-soft-delete: foreign key
            // tetap menahan penghapusan kategori selama barisnya ada.
            ->withCount(['itemReports' => fn ($query) => $query->withTrashed()])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category = Category::create([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AdminActivityLog::record($request->user(), 'category.created', $category, [
            'name' => $category->name,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'category-created');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        AdminActivityLog::record($request->user(), 'category.updated', $category, [
            'name' => $category->name,
            'is_active' => $category->is_active,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'category-updated');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        // `withTrashed()` wajib: foreign key `restrictOnDelete` juga menahan
        // baris laporan yang sudah di-soft-delete. Tanpa ini, penghapusan
        // lolos pengecekan lalu gagal di database dengan error 500.
        if ($category->itemReports()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->withErrors([
                    'category' => __('Kategori tidak dapat dihapus karena masih digunakan oleh laporan. Nonaktifkan kategori jika tidak ingin dipakai lagi.'),
                ]);
        }

        $name = $category->name;
        $categoryId = $category->id;
        $category->delete();

        AdminActivityLog::record($request->user(), 'category.deleted', $category, [
            'id' => $categoryId,
            'name' => $name,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'category-deleted');
    }
}
