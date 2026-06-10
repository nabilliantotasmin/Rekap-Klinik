<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Dashboard Dokter: menampilkan ringkasan pasien yang harus ditangani.
 */
class DokterDashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = now()->toDateString();

        // Antrian yang masih menunggu untuk ditangani hari ini.
        $antrianMenunggu = Visit::with('pasien')
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->where('status', 'menunggu')
            ->orderBy('nomor_antrian')
            ->get();

        // Pasien yang sedang ditangani oleh dokter yang login.
        $sedangDitangani = Visit::with('pasien')
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->where('status', 'ditangani')
            ->where('dokter_id', Auth::id())
            ->orderBy('nomor_antrian')
            ->get();

        $ringkasan = [
            'menunggu' => $antrianMenunggu->count(),
            'ditangani' => $sedangDitangani->count(),
            'selesai' => Visit::whereDate('tanggal_kunjungan', $hariIni)->where('status', 'selesai')->count(),
        ];

        return view('dokter.dashboard', compact('antrianMenunggu', 'sedangDitangani', 'ringkasan'));
    }
}
