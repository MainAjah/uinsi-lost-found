<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Kerangka dashboard admin.
     *
     * Sengaja belum menampilkan statistik apa pun: modul laporan,
     * klaim, dan kategori belum ada. Angka yang ditampilkan sebelum
     * modulnya ada akan menyesatkan.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
