]<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItemReportModerationController;
use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [PublicReportController::class, 'home'])->name('home');

    // Halaman daftar laporan sudah digabung ke beranda; tautan lama diarahkan ke sana.
    Route::get('/laporan', fn (Request $request) => redirect()->to(route('home', $request->query()).'#laporan-terbaru'));
    Route::get('/laporan/{report}', [PublicReportController::class, 'show'])->name('public.reports.show');
});

// Halaman dashboard lama tetap tersedia agar tautan lama tidak rusak.
Route::get('/dashboard', fn () => redirect()->route('home'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('reports', ItemReportController::class);

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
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

        Route::get('/history', [ItemReportModerationController::class, 'history'])->name('history');

        Route::get('/reports', [ItemReportModerationController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [ItemReportModerationController::class, 'show'])->name('reports.show');
        Route::post('/reports/{report}/approve', [ItemReportModerationController::class, 'approve'])->name('reports.approve');
        Route::post('/reports/{report}/reject', [ItemReportModerationController::class, 'reject'])->name('reports.reject');
        Route::post('/reports/{report}/return', [ItemReportModerationController::class, 'markReturned'])->name('reports.return');
        Route::delete('/reports/{report}', [ItemReportModerationController::class, 'destroy'])->name('reports.destroy');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
    });

require __DIR__.'/auth.php';