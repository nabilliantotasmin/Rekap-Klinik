<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Fitur "Ganti Password" yang dapat diakses semua pengguna (Dokter & Staf).
 */
class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.ganti-password');
    }

    public function update(Request $request): RedirectResponse
    {
        // Validasi: password lama harus benar, password baru minimal 8 karakter & dikonfirmasi.
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($validated['password']); // cast 'hashed' juga menjamin Bcrypt
        $user->save();

        return back()->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
