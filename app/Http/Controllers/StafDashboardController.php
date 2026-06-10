<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\View\View;

/**
 * Dashboard Staf Administrasi: menampilkan ringkasan antrian hari ini.
 */
class StafDashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = now()->toDateString();

        // Ambil seluruh kunjungan hari ini beserta data pasien (eager load -> hindari N+1).
        $antrianHariIni = Visit::with('pasien')
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->orderBy('nomor_antrian')
            ->get();

        // Ringkasan jumlah per status.
        $ringkasan = [
            'total' => $antrianHariIni->count(),
            'menunggu' => $antrianHariIni->where('status', 'menunggu')->count(),
            'ditangani' => $antrianHariIni->where('status', 'ditangani')->count(),
            'selesai' => $antrianHariIni->where('status', 'selesai')->count(),
        ];

        return view('staf.dashboard', compact('antrianHariIni', 'ringkasan'));
    }
}
