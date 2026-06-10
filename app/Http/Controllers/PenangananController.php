<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Menangani aksi Dokter terhadap antrian: "Terima Pasien" dan "Selesaikan".
 */
class PenangananController extends Controller
{
    /**
     * Dokter menerima pasien dari antrian -> status menjadi "ditangani".
     */
    public function terima(Visit $kunjungan): RedirectResponse
    {
        // Hanya antrian yang masih menunggu yang bisa diterima.
        if ($kunjungan->status !== 'menunggu') {
            return back()->withErrors(['kunjungan' => 'Pasien ini sudah tidak berada dalam antrian.']);
        }

        $kunjungan->update([
            'status' => 'ditangani',
            'dokter_id' => Auth::id(),
        ]);

        // Langsung arahkan ke halaman rekam medis pasien tersebut.
        return redirect()
            ->route('riwayat.show', $kunjungan->pasien_id)
            ->with('status', 'Pasien diterima. Silakan isi rekam medis.');
    }

    /**
     * Menandai penanganan pasien selesai.
     */
    public function selesai(Visit $kunjungan): RedirectResponse
    {
        // Pastikan kunjungan ini sedang ditangani oleh dokter yang login.
        if ($kunjungan->status !== 'ditangani' || $kunjungan->dokter_id !== Auth::id()) {
            return back()->withErrors(['kunjungan' => 'Aksi tidak diizinkan untuk kunjungan ini.']);
        }

        $kunjungan->update(['status' => 'selesai']);

        return redirect()->route('dokter.dashboard')->with('status', 'Penanganan pasien telah diselesaikan.');
    }
}
