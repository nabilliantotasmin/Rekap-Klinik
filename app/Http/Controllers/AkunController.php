<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Pengelolaan Akun Pengguna (Dokter & Staf Administrasi) oleh Admin / Pemilik Klinik.
 * Hanya Admin yang boleh membuat akun, mereset kata sandi, dan menghapus akun
 * (dibatasi melalui middleware 'role:admin' pada routes).
 *
 * Akun dengan peran 'admin' TIDAK dikelola di sini demi keamanan
 * (mencegah pemilik menghapus/mengunci dirinya sendiri).
 */
class AkunController extends Controller
{
    /** Peran yang boleh dikelola lewat halaman ini. */
    private const PERAN_DIKELOLA = ['dokter', 'staf_administrasi'];

    /**
     * Menampilkan daftar akun dokter & staf.
     */
    public function index(): View
    {
        $akun = User::whereIn('role', self::PERAN_DIKELOLA)
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.akun.index', compact('akun'));
    }

    public function create(): View
    {
        return view('admin.akun.create');
    }

    /**
     * Menyimpan akun baru. Peran dibatasi pada dokter/staf dan kata sandi
     * di-hash via Bcrypt (cast 'hashed' pada model User).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'role' => ['required', Rule::in(self::PERAN_DIKELOLA)],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.alpha_dash' => 'Nama pengguna hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Nama pengguna sudah digunakan.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'email' => $validated['email'] ?? null,
            'password' => $validated['password'], // di-hash otomatis oleh cast 'hashed'
        ]);

        return redirect()->route('akun.index')->with('status', 'Akun berhasil dibuat.');
    }

    /**
     * Form reset kata sandi untuk satu akun.
     */
    public function reset(User $user): View
    {
        $this->pastikanDapatDikelola($user);

        return view('admin.akun.reset', ['akun' => $user]);
    }

    /**
     * Memproses reset kata sandi akun oleh admin (tanpa perlu sandi lama).
     */
    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $this->pastikanDapatDikelola($user);

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('akun.index')->with('status', "Kata sandi akun {$user->name} berhasil direset.");
    }

    /**
     * Menghapus akun dokter/staf.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->pastikanDapatDikelola($user);

        $nama = $user->name;
        $user->delete();

        return redirect()->route('akun.index')->with('status', "Akun {$nama} berhasil dihapus.");
    }

    /**
     * Pastikan akun yang dikelola adalah dokter/staf (bukan admin).
     * Mencegah admin mereset/menghapus akun admin lain melalui ID manual.
     */
    protected function pastikanDapatDikelola(User $user): void
    {
        abort_unless(in_array($user->role, self::PERAN_DIKELOLA, true), 403, 'Akun ini tidak dapat dikelola.');
    }
}
