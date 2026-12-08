<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ClaimModerationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItemReportModerationController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicReportController::class, 'home'])->name('home');
// Halaman daftar laporan sudah digabung ke beranda; tautan lama diarahkan ke sana.
Route::get('/laporan', fn (Request $request) => redirect()->to(route('home', $request->query()).'#laporan-terbaru'));
Route::get('/laporan/{report}', [PublicReportController::class, 'show'])->name('public.reports.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('reports', ItemReportController::class);

    Route::get('/laporan/{report}/klaim', [ClaimController::class, 'create'])->name('reports.claims.create');
    Route::post('/laporan/{report}/klaim', [ClaimController::class, 'store'])->name('reports.claims.store');

    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::get('/claims/{claim}/edit', [ClaimController::class, 'edit'])->name('claims.edit');
    Route::put('/claims/{claim}', [ClaimController::class, 'update'])->name('claims.update');
    Route::get('/claims/{claim}/evidence', [ClaimController::class, 'evidence'])->name('claims.evidence');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

/*
 * Area admin. Dua lapis pengamanan:
 * - `auth`  : pengunjung diarahkan ke halaman login
 * - `admin` : pengguna biasa ditolak dengan 403
 * Pemeriksaan tetap dilakukan di server, bukan hanya menyembunyikan menu.
 */
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reports', [ItemReportModerationController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [ItemReportModerationController::class, 'show'])->name('reports.show');
        Route::post('/reports/{report}/approve', [ItemReportModerationController::class, 'approve'])->name('reports.approve');
        Route::post('/reports/{report}/reject', [ItemReportModerationController::class, 'reject'])->name('reports.reject');
        Route::post('/reports/{report}/return', [ItemReportModerationController::class, 'markReturned'])->name('reports.return');

        Route::get('/claims', [ClaimModerationController::class, 'index'])->name('claims.index');
        Route::get('/claims/{claim}', [ClaimModerationController::class, 'show'])->name('claims.show');
        Route::post('/claims/{claim}/under-review', [ClaimModerationController::class, 'markUnderReview'])->name('claims.under-review');
        Route::post('/claims/{claim}/needs-more-info', [ClaimModerationController::class, 'requestMoreInfo'])->name('claims.needs-more-info');
        Route::post('/claims/{claim}/approve', [ClaimModerationController::class, 'approve'])->name('claims.approve');
        Route::post('/claims/{claim}/reject', [ClaimModerationController::class, 'reject'])->name('claims.reject');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
    });

require __DIR__.'/auth.php';
