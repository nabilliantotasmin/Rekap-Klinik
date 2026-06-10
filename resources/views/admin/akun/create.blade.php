<x-layouts.app title="Tambah Akun" heading="Tambah Akun Pengguna">
    <div class="max-w-lg rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('akun.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                       placeholder="Nama lengkap pengguna">
            </div>

            <div>
                <label for="role" class="mb-1 block text-sm font-medium text-slate-700">Peran</label>
                <select id="role" name="role" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                    <option value="" disabled @selected(! old('role'))>— Pilih peran —</option>
                    <option value="dokter" @selected(old('role') === 'dokter')>Dokter</option>
                    <option value="staf_administrasi" @selected(old('role') === 'staf_administrasi')>Staf Administrasi</option>
                </select>
            </div>

            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengguna</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                       placeholder="Dipakai untuk login">
                <p class="mt-1 text-xs text-slate-500">Hanya huruf, angka, tanda hubung (-), dan garis bawah (_).</p>
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email <span class="text-slate-400">(opsional)</span></label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                       placeholder="email@contoh.test">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
                    Buat Akun
                </button>
                <a href="{{ route('akun.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
