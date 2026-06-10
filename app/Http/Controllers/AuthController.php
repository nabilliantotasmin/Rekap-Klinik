<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Menangani autentikasi: login (berbasis username) dan logout.
 */
class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        // Jika sudah login, langsung ke dashboard sesuai peran.
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    /**
     * Memproses login menggunakan username dan password.
     * Eloquent + Auth::attempt mencegah SQL Injection dan password diverifikasi via Bcrypt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Nama pengguna wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectByRole();
        }

        return back()
            ->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])
            ->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Arahkan pengguna ke dashboard sesuai perannya.
     */
    protected function redirectByRole(): RedirectResponse
    {
        $user = Auth::user();

        return match (true) {
            $user->isAdmin() => redirect()->route('admin.dashboard'),
            $user->isDokter() => redirect()->route('dokter.dashboard'),
            default => redirect()->route('staf.dashboard'),
        };
    }
}
