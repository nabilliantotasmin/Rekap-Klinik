<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model MedicalHistory memetakan tabel "riwayat_medis" (rekam medis).
 * Akses penuh hanya untuk Dokter.
 */
class MedicalHistory extends Model
{
    protected $table = 'riwayat_medis';

    protected $fillable = [
        'pasien_id',
        'kunjungan_id',
        'dokter_id',
        'keluhan',
        'diagnosa',
        'tindakan',
        'catatan',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'pasien_id');
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Visit::class, 'kunjungan_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }
}
