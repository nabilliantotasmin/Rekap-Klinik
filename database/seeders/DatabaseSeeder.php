<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Membuat akun default: 1 Admin (pemilik klinik) dan 1 Dokter.
     * Password di-hash otomatis (cast 'hashed' pada model User memakai Bcrypt).
     *
     * Akun dokter & staf tambahan TIDAK dibuat di sini — hanya Admin yang
     * dapat membuat akun melalui menu "Kelola Akun".
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Pemilik Klinik',
                'role' => 'admin',
                'email' => 'admin@auliamedika.test',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'dokter'],
            [
                'name' => 'dr. Aulia',
                'role' => 'dokter',
                'email' => 'dokter@auliamedika.test',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
