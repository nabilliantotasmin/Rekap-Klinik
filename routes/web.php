<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterDashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PenangananController;
use App\Http\Controllers\RiwayatMedisController;
use App\Http\Controllers\StafDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama -> arahkan ke login (login akan meneruskan ke dashboard bila sudah masuk).
Route::get('/', fn () => redirect()->route('login'));

/*
 * Autentikasi (tamu).
 */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

/*
 * Route untuk pengguna yang sudah login (Admin, Dokter & Staf).
 */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Laporan kunjungan — dapat diakses semua peran (Admin, Staf & Dokter).
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    /*
     * Modul Admin / Pemilik Klinik (role: admin).
     * Admin memiliki akses penuh; bagian eksklusif admin adalah pengelolaan
     * akun pengguna dan penggantian kata sandi.
     */
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Ganti kata sandi sendiri — hanya admin yang punya akses ubah sandi.
        Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/ganti-password', [PasswordController::class, 'update'])->name('password.update');

        // Pengelolaan Akun (Dokter & Staf) — hanya admin yang dapat membuat/reset/hapus akun.
        Route::get('/admin/akun', [AkunController::class, 'index'])->name('akun.index');
        Route::get('/admin/akun/tambah', [AkunController::class, 'create'])->name('akun.create');
        Route::post('/admin/akun', [AkunController::class, 'store'])->name('akun.store');
        Route::get('/admin/akun/{user}/reset-sandi', [AkunController::class, 'reset'])->name('akun.reset');
        Route::put('/admin/akun/{user}/reset-sandi', [AkunController::class, 'updatePassword'])->name('akun.reset.update');
        Route::delete('/admin/akun/{user}', [AkunController::class, 'destroy'])->name('akun.destroy');
    });

    /*
     * Modul Staf Administrasi (role: staf_administrasi).
     * Admin juga boleh mengakses sebagai pemilik klinik.
     */
    Route::middleware('role:staf_administrasi,admin')->group(function () {
        Route::get('/staf/dashboard', [StafDashboardController::class, 'index'])->name('staf.dashboard');

        Route::get('/staf/antrian', [AntrianController::class, 'index'])->name('antrian.index');
        Route::get('/staf/antrian/tambah', [AntrianController::class, 'create'])->name('antrian.create');
        Route::post('/staf/antrian', [AntrianController::class, 'store'])->name('antrian.store');
    });

    /*
     * Modul Dokter (role: dokter). Termasuk akses penuh Rekam Medis.
     * Admin juga boleh mengakses sebagai pemilik klinik.
     */
    Route::middleware('role:dokter,admin')->group(function () {
        Route::get('/dokter/dashboard', [DokterDashboardController::class, 'index'])->name('dokter.dashboard');

        // Aksi terhadap antrian.
        Route::post('/dokter/terima/{kunjungan}', [PenangananController::class, 'terima'])->name('penanganan.terima');
        Route::post('/dokter/selesai/{kunjungan}', [PenangananController::class, 'selesai'])->name('penanganan.selesai');

        // CRUD Rekam Medis. Route spesifik (edit/update/destroy) didefinisikan
        // sebelum route dinamis {pasien} agar tidak saling tertukar.
        Route::get('/dokter/rekam-medis', [RiwayatMedisController::class, 'pasien'])->name('riwayat.pasien');
        Route::get('/dokter/rekam-medis/riwayat/{riwayat}/ubah', [RiwayatMedisController::class, 'edit'])->name('riwayat.edit');
        Route::put('/dokter/rekam-medis/riwayat/{riwayat}', [RiwayatMedisController::class, 'update'])->name('riwayat.update');
        Route::delete('/dokter/rekam-medis/riwayat/{riwayat}', [RiwayatMedisController::class, 'destroy'])->name('riwayat.destroy');
        Route::get('/dokter/rekam-medis/{pasien}', [RiwayatMedisController::class, 'show'])->name('riwayat.show');
        Route::post('/dokter/rekam-medis/{pasien}', [RiwayatMedisController::class, 'store'])->name('riwayat.store');
    });
});
