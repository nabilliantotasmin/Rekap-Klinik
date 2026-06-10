<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel riwayat_medis mencatat keluhan, diagnosa, dan tindakan dari dokter.
     * Hanya dapat diakses/diubah oleh Dokter (lihat RoleMiddleware).
     */
    public function up(): void
    {
        Schema::create('riwayat_medis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('kunjungan_id')->nullable()->constrained('kunjungan')->nullOnDelete();
            $table->foreignId('dokter_id')->constrained('users');       // dokter pencatat
            $table->text('keluhan')->nullable();
            $table->text('diagnosa');
            $table->text('tindakan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_medis');
    }
};
