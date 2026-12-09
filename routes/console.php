<?php

use App\Models\ItemReport;
use App\Models\Notification;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reports:purge-expired', function () {
    $reports = ItemReport::query()->overdue()->get();

    foreach ($reports as $report) {
        DB::transaction(function () use ($report): void {
            Notification::forceCreate([
                'user_id' => $report->user_id,
                'title' => __('Laporan Dihapus'),
                'body' => __('Laporan ":judul" terhapus otomatis karena sudah lewat 4 bulan.', ['judul' => $report->title]),
            ]);

            $report->delete();
        });
    }

    $this->info($reports->count().' barang lewat 4 bulan dihapus.');
})->purpose('Hapus barang temuan yang tidak diambil lebih dari 4 bulan');

Schedule::command('reports:purge-expired')->hourly();