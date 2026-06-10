<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'role', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Apakah pengguna ini seorang Admin (pemilik klinik) dengan akses penuh.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Apakah pengguna ini seorang Dokter.
     */
    public function isDokter(): bool
    {
        return $this->role === 'dokter';
    }

    /**
     * Apakah pengguna ini seorang Staf Administrasi.
     */
    public function isStaf(): bool
    {
        return $this->role === 'staf_administrasi';
    }

    /**
     * Riwayat medis yang dicatat oleh dokter ini.
     */
    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'dokter_id');
    }
}
