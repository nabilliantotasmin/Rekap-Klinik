<?php

namespace App\Http\Controllers;

use App\Models\MedicalHistory;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Laporan Kunjungan Pasien — dapat diakses Staf Administrasi dan Dokter.
 * Mendukung filter periode: mingguan, bulanan, dan tahunan, serta data untuk grafik.
 */
class LaporanController extends Controller
{
    /**
     * Halaman laporan interaktif (dengan filter & grafik).
     */
    public function index(Request $request): View
    {
        return view('laporan.index', $this->kumpulkanData($this->periode($request)));
    }

    /**
     * Halaman dokumen cetak laporan (gaya kertas, siap disimpan sebagai PDF).
     */
    public function cetak(Request $request): View
    {
        return view('laporan.cetak', $this->kumpulkanData($this->periode($request)));
    }

    /**
     * Mengambil & memvalidasi periode dari request (default: bulanan).
     */
    protected function periode(Request $request): string
    {
        $periode = $request->input('periode', 'bulan');

        return in_array($periode, ['minggu', 'bulan', 'tahun'], true) ? $periode : 'bulan';
    }

    /**
     * Mengumpulkan seluruh data laporan untuk sebuah periode:
     * ringkasan, data grafik, dan rincian kunjungan.
     *
     * @return array<string, mixed>
     */
    protected function kumpulkanData(string $periode): array
    {
        [$mulai, $selesai, $labelPeriode] = $this->rentangPeriode($periode);

        // Daftar kunjungan dalam periode terpilih (eager load -> hindari N+1).
        $kunjungan = Visit::with(['pasien', 'dokter'])
            ->whereBetween('tanggal_kunjungan', [$mulai->toDateString(), $selesai->toDateString()])
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('nomor_antrian')
            ->get();

        // Ringkasan angka.
        $ringkasan = [
            'total' => $kunjungan->count(),
            'laki' => $kunjungan->filter(fn ($k) => $k->pasien?->jenis_kelamin === 'L')->count(),
            'perempuan' => $kunjungan->filter(fn ($k) => $k->pasien?->jenis_kelamin === 'P')->count(),
            'selesai' => $kunjungan->where('status', 'selesai')->count(),
        ];

        // Grafik 1: jumlah kunjungan per bulan untuk tahun berjalan.
        $perBulan = $this->pasienPerBulan(now()->year);

        // Grafik 2: demografi pasien (berdasarkan jenis kelamin) dalam periode.
        $demografi = [
            'Laki-laki' => $ringkasan['laki'],
            'Perempuan' => $ringkasan['perempuan'],
        ];

        // Grafik 3: diagnosa terbanyak (Top 5) dalam periode.
        $penyakitTerbanyak = MedicalHistory::query()
            ->whereBetween('created_at', [$mulai->startOfDay(), $selesai->endOfDay()])
            ->selectRaw('diagnosa, COUNT(*) as jumlah')
            ->groupBy('diagnosa')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->pluck('jumlah', 'diagnosa')
            ->toArray();

        return [
            'periode' => $periode,
            'labelPeriode' => $labelPeriode,
            'dicetakPada' => now(),
            'kunjungan' => $kunjungan,
            'ringkasan' => $ringkasan,
            'perBulan' => $perBulan,
            'demografi' => $demografi,
            'penyakitTerbanyak' => $penyakitTerbanyak,
        ];
    }

    /**
     * Menentukan rentang tanggal [mulai, selesai] dan labelnya untuk sebuah periode.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    protected function rentangPeriode(string $periode): array
    {
        return match ($periode) {
            'minggu' => [now()->startOfWeek(), now()->endOfWeek(), 'Minggu Ini'],
            'tahun' => [now()->startOfYear(), now()->endOfYear(), 'Tahun ' . now()->year],
            default => [now()->startOfMonth(), now()->endOfMonth(), now()->translatedFormat('F Y')],
        };
    }

    /**
     * Menghitung jumlah kunjungan per bulan (Jan–Des) pada satu tahun.
     *
     * @return array<string, int> label bulan => jumlah
     */
    protected function pasienPerBulan(int $tahun): array
    {
        // Query agregasi: jumlah kunjungan dikelompokkan per bulan.
        $data = Visit::query()
            ->whereYear('tanggal_kunjungan', $tahun)
            ->selectRaw('MONTH(tanggal_kunjungan) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $hasil = [];
        foreach ($namaBulan as $i => $label) {
            $hasil[$label] = (int) ($data[$i + 1] ?? 0);
        }

        return $hasil;
    }
}
