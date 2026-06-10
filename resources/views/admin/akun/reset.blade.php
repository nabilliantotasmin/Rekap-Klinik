<x-layouts.app title="Reset Kata Sandi" heading="Reset Kata Sandi">
    <div class="max-w-lg rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <p class="mb-4 text-sm text-slate-600">
            Mengatur ulang kata sandi untuk akun
            <span class="font-semibold text-slate-800">{{ $akun->name }}</span>
            <span class="text-slate-400">(@ {{ $akun->username }} — {{ $akun->isDokter() ? 'Dokter' : 'Staf Administrasi' }})</span>.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('akun.reset.update', $akun) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
                    Reset Kata Sandi
                </button>
                <a href="{{ route('akun.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
