# AI Agent Rules: Sistem Informasi Klinik Aulia Medika

## 1. Tech Stack (Wajib)
- **Backend:** PHP dengan Framework Laravel.
- **Frontend:** HTML, CSS, JavaScript (Gunakan Blade Templating).
- **Database:** MySQL.
- **Environment:** Disiapkan untuk berjalan di atas Laragon/XAMPP.

## 2. Aturan Peran Pengguna (Role-Based Access)
Sistem memiliki dua peran utama dengan batasan hak akses yang sangat ketat:
- **Staf Administrasi:** - HANYA dapat menambahkan data antrian pasien (Nama Pasien dan Jenis Kelamin).
  - Dapat membuat dan melihat Laporan Kunjungan Pasien (mingguan, bulanan, tahunan).
  - TIDAK BOLEH mengakses, merubah, atau menghapus data riwayat penyakit/medis pasien.
- **Dokter:**
  - Dapat melihat daftar pasien dan "menerima pasien".
  - Memiliki akses penuh (Tambah, Ubah, Hapus) pada modul Riwayat Pasien / Rekam Medis.
  - Dapat melihat Laporan Kunjungan Pasien.

## 3. Gaya Penulisan Kode & Bahasa
- **Bahasa UI:** Gunakan **Bahasa Indonesia** yang baku dan formal untuk semua antarmuka pengguna (tombol, label, pesan error, notifikasi).
- **Penamaan Variabel/Model:** Gunakan Bahasa Inggris untuk struktur kode (contoh: `User`, `Patient`, `Visit`, `MedicalHistory`) agar sesuai dengan standar konvensi Laravel, namun tampilkan dalam Bahasa Indonesia di views/UI.
- **Keamanan:** Pastikan password di-hash menggunakan standar keamanan Laravel (Bcrypt). Hindari celah SQL Injection dengan menggunakan Eloquent ORM.

## 4. Proses Pengembangan (Vibecoding Workflow)
- **Bertahap:** Kerjakan `plan.md` langkah demi langkah. Jangan melompat ke fase berikutnya sebelum fase saat ini selesai dan berfungsi.
- **Konfirmasi UI:** Sebelum mengimplementasikan antarmuka visualisasi (grafik), tanyakan kepada saya (user) library apa yang ingin digunakan atau tawarkan opsi yang paling ringan.
- **Keterbacaan Kode:** Berikan komentar singkat pada fungsi-fungsi krusial, terutama yang berkaitan dengan query rekapitulasi data kunjungan dan validasi formulir.