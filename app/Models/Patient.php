<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Patient memetakan tabel "pasien".
 * Nama kelas memakai Bahasa Inggris (konvensi Laravel), tabel & kolom Bahasa Indonesia.
 */
class Patient extends Model
{
    protected $table = 'pasien';

    protected $fillable = ['nama', 'jenis_kelamin'];

    /**
     * Label jenis kelamin untuk ditampilkan di UI (Bahasa Indonesia).
     */
    public function jenisKelaminLabel(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Visit::class, 'pasien_id');
    }

    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'pasien_id');
    }
}
