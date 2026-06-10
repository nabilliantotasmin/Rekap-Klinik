<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Visit memetakan tabel "kunjungan" (antrian harian pasien).
 */
class Visit extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'pasien_id',
        'tanggal_kunjungan',
        'nomor_antrian',
        'status',
        'staf_id',
        'dokter_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    /**
     * Label status dalam Bahasa Indonesia untuk UI.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'ditangani' => 'Sedang Ditangani',
            'selesai' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'pasien_id');
    }

    public function staf(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staf_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'kunjungan_id');
    }
}
