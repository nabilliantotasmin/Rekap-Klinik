<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel kunjungan mencatat antrian dan waktu kunjungan pasien per hari.
     */
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->date('tanggal_kunjungan');                          // tanggal antrian
            $table->unsignedInteger('nomor_antrian');                   // nomor urut antrian pada hari tsb
            $table->enum('status', ['menunggu', 'ditangani', 'selesai'])->default('menunggu');
            $table->foreignId('staf_id')->constrained('users');         // staf yang menginput antrian
            $table->foreignId('dokter_id')->nullable()->constrained('users'); // dokter yang menerima pasien
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
