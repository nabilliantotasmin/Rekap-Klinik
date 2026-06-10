<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Mengelola Data Antrian Pasien (Create & Read) untuk Staf Administrasi.
 * Staf HANYA boleh menambahkan nama pasien & jenis kelamin ke antrian harian.
 */
class AntrianController extends Controller
{
    /**
     * Menampilkan daftar antrian. Default: hari ini, bisa difilter per tanggal.
     */
    public function index(Request $request): View
    {
        $tanggal = $request->date('tanggal')?->toDateString() ?? now()->toDateString();

        $antrian = Visit::with(['pasien', 'dokter'])
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->orderBy('nomor_antrian')
            ->get();

        return view('staf.antrian.index', compact('antrian', 'tanggal'));
    }

    public function create(): View
    {
        return view('staf.antrian.create');
    }

    /**
     * Menyimpan pasien baru sekaligus menambahkannya ke antrian hari ini.
     * Memakai transaksi DB agar pembuatan pasien & nomor antrian konsisten.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
        ], [
            'nama.required' => 'Nama pasien wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
        ]);

        DB::transaction(function () use ($validated) {
            $pasien = Patient::create([
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
            ]);

            $tanggal = now()->toDateString();

            // Nomor antrian = jumlah kunjungan hari ini + 1 (urut per hari).
            $nomorAntrian = Visit::whereDate('tanggal_kunjungan', $tanggal)->max('nomor_antrian') + 1;

            Visit::create([
                'pasien_id' => $pasien->id,
                'tanggal_kunjungan' => $tanggal,
                'nomor_antrian' => $nomorAntrian,
                'status' => 'menunggu',
                'staf_id' => Auth::id(),
            ]);
        });

        return redirect()->route('antrian.index')->with('status', 'Pasien berhasil ditambahkan ke antrian.');
    }
}
