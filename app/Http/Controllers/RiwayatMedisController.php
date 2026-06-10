<?php

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * CRUD Riwayat Pasien / Rekam Medis — AKSES PENUH HANYA UNTUK DOKTER.
 * Route controller ini dilindungi middleware 'role:dokter'.
 */
class RiwayatMedisController extends Controller
{
    /**
     * Daftar pasien: yang sedang ditangani oleh dokter + seluruh pasien
     * (untuk melihat/menambah riwayat).
     */
    public function pasien(): View
    {
        $hariIni = now()->toDateString();

        // Pasien yang sedang ditangani dokter yang login (prioritas penanganan).
        $sedangDitangani = Visit::with('pasien')
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->where('status', 'ditangani')
            ->where('dokter_id', Auth::id())
            ->orderBy('nomor_antrian')
            ->get();

        // Hanya pasien yang SUDAH memiliki riwayat medis (sudah pernah ditangani/dicatat).
        // Pasien yang masih menunggu / belum selesai tidak ditampilkan di sini —
        // mereka baru bisa diisi rekam medisnya lewat bagian "Sedang Anda Tangani".
        $semuaPasien = Patient::withCount('riwayatMedis')
            ->whereHas('riwayatMedis')
            ->orderBy('nama')
            ->get();

        return view('dokter.riwayat.index', compact('sedangDitangani', 'semuaPasien'));
    }

    /**
     * Detail rekam medis seorang pasien: seluruh riwayat + form tambah.
     */
    public function show(Patient $pasien): View
    {
        $riwayat = $pasien->riwayatMedis()
            ->with('dokter')
            ->latest()
            ->get();

        // Kunjungan aktif (ditangani) milik dokter ini untuk pasien tsb, jika ada.
        $kunjunganAktif = Visit::where('pasien_id', $pasien->id)
            ->where('status', 'ditangani')
            ->where('dokter_id', Auth::id())
            ->whereDate('tanggal_kunjungan', now()->toDateString())
            ->first();

        return view('dokter.riwayat.show', compact('pasien', 'riwayat', 'kunjunganAktif'));
    }

    /**
     * Menambah catatan rekam medis baru untuk pasien.
     */
    public function store(Request $request, Patient $pasien): RedirectResponse
    {
        $validated = $this->validateRiwayat($request);

        $pasien->riwayatMedis()->create([
            'kunjungan_id' => $request->input('kunjungan_id'), // dikaitkan ke kunjungan aktif bila ada
            'dokter_id' => Auth::id(),
            'keluhan' => $validated['keluhan'],
            'diagnosa' => $validated['diagnosa'],
            'tindakan' => $validated['tindakan'],
            'catatan' => $validated['catatan'],
        ]);

        return redirect()->route('riwayat.show', $pasien->id)->with('status', 'Rekam medis berhasil ditambahkan.');
    }

    public function edit(MedicalHistory $riwayat): View
    {
        $riwayat->load('pasien');

        return view('dokter.riwayat.edit', compact('riwayat'));
    }

    public function update(Request $request, MedicalHistory $riwayat): RedirectResponse
    {
        $validated = $this->validateRiwayat($request);

        $riwayat->update($validated);

        return redirect()->route('riwayat.show', $riwayat->pasien_id)->with('status', 'Rekam medis berhasil diperbarui.');
    }

    public function destroy(MedicalHistory $riwayat): RedirectResponse
    {
        $pasienId = $riwayat->pasien_id;
        $riwayat->delete();

        return redirect()->route('riwayat.show', $pasienId)->with('status', 'Rekam medis berhasil dihapus.');
    }

    /**
     * Validasi formulir rekam medis. Diagnosa wajib diisi.
     *
     * @return array<string, mixed>
     */
    protected function validateRiwayat(Request $request): array
    {
        return $request->validate([
            'keluhan' => ['nullable', 'string'],
            'diagnosa' => ['required', 'string', 'max:255'],
            'tindakan' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
        ], [
            'diagnosa.required' => 'Diagnosa wajib diisi.',
        ]);
    }
}
