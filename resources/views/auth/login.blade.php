<x-layouts.guest title="Masuk">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-slate-900">Klinik Aulia Medika</h1>
            <p class="mt-1 text-sm text-slate-500">Sistem Informasi Rekapitulasi Kunjungan Pasien</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-6 text-lg font-semibold text-slate-800">Masuk ke Akun Anda</h2>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="username" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengguna</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                           placeholder="contoh: dokter / staf">
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    Ingat saya
                </label>

                <button type="submit"
                        class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 focus:ring-2 focus:ring-sky-300 focus:outline-none">
                    Masuk
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">&copy; {{ date('Y') }} Klinik Aulia Medika</p>
    </div>
</x-layouts.guest>
