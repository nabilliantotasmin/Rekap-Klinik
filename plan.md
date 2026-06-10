# Project Plan: Sistem Informasi Klinik Aulia Medika

## Deskripsi Proyek
Membangun sistem informasi berbasis web untuk rekapitulasi dan visualisasi kunjungan pasien di Klinik Aulia Medika menggunakan kerangka kerja Laravel. Sistem ini akan menggantikan pencatatan manual menjadi terkomputerisasi.

## Fase 1: Setup Proyek & Database (Fondasi)
- [x] Inisialisasi proyek Laravel baru.
- [x] Setup koneksi database MySQL.
- [x] Buat skema database dan *migrations* untuk:
  - `users` (dengan penambahan kolom `role`: 'dokter', 'staf_administrasi').
  - `pasien` (data identitas dasar pasien seperti nama, jenis kelamin).
  - `kunjungan` (mencatat antrian dan waktu kunjungan).
  - `riwayat_medis` (mencatat penyakit, diagnosa, dan tindakan).
- [x] Buat *Seeder* untuk akun default (1 Dokter, 1 Staf Administrasi).

## Fase 2: Autentikasi & Otorisasi
- [x] Buat sistem Login menggunakan username dan password.
- [x] Implementasikan *Middleware* untuk membatasi akses berdasarkan peran (Role-Based Access Control):
  - Dokter.
  - Staf Administrasi.
- [x] Buat fitur "Ganti Password" yang bisa diakses oleh semua pengguna.

## Fase 3: Modul Staf Administrasi
- [x] Buat halaman Dashboard Staf (menampilkan ringkasan antrian hari ini).
- [x] Buat fitur CRUD (Create, Read) untuk Data Antrian Pasien:
  - Input Nama Pasien dan Jenis Kelamin.
  - Tambahkan ke antrian kunjungan hari ini.
- [x] Buat fitur untuk melihat dan membuat Laporan Kunjungan (Filter: Seminggu, Sebulan, Setahun).

## Fase 4: Modul Dokter & Riwayat Pasien
- [x] Buat halaman Dashboard Dokter (menampilkan ringkasan pasien yang harus ditangani).
- [x] Buat fitur "Terima Pasien" dari daftar antrian.
- [x] Buat fitur CRUD Riwayat Pasien (Tambah, Ubah, Hapus riwayat penyakit untuk pasien yang sedang ditangani).
- [x] Berikan akses kepada Dokter untuk melihat Laporan Kunjungan Pasien.

## Fase 5: Visualisasi & Rekapitulasi Data (Reporting)
- [x] Integrasikan library chart/grafik (ApexCharts via CDN) di halaman Laporan.
- [x] Buat visualisasi data interaktif:
  - Grafik jumlah pasien per bulan/tahun.
  - Grafik demografi pasien (berdasarkan jenis kelamin).
  - Grafik penyakit terbanyak (opsional, berdasarkan riwayat).

## Fase 6: UI/UX & Polish
- [x] Rapikan antarmuka menggunakan HTML, CSS, dan JS (Tailwind CSS via Vite).
- [x] Pastikan navigasi mudah dipahami dan *responsive*.
- [ ] Lakukan *testing* alur data dari Input Staf -> Penanganan Dokter -> Output Laporan. _(perlu dijalankan manual oleh user — lihat instruksi di bawah)_