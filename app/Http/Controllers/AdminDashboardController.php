<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\View\View;

/**
 * Dashboard Admin / Pemilik Klinik: ringkasan menyeluruh kondisi klinik
 * (kunjungan hari ini, total pasien, serta jumlah akun pengguna).
 */
class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = now()->toDateString();

        $kunjunganHariIni = Visit::whereDate('tanggal_kunjungan', $hariIni)->get();

        $ringkasan = [
            'kunjungan_hari_ini' => $kunjunganHariIni->count(),
            'menunggu' => $kunjunganHariIni->where('status', 'menunggu')->count(),
            'selesai' => $kunjunganHariIni->where('status', 'selesai')->count(),
            'total_pasien' => Patient::count(),
            'akun_dokter' => User::where('role', 'dokter')->count(),
            'akun_staf' => User::where('role', 'staf_administrasi')->count(),
        ];

        return view('admin.dashboard', compact('ringkasan'));
    }
}
