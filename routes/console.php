<?php

use App\Models\ItemReport;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reports:purge-expired', function () {
    $reports = ItemReport::query()->overdue()->get();

    foreach ($reports as $report) {
        $report->delete();
    }

    $this->info($reports->count().' barang lewat 4 bulan dihapus.');
})->purpose('Hapus barang temuan yang tidak diambil lebih dari 4 bulan');

Schedule::command('reports:purge-expired')->hourly();