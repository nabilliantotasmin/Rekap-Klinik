<x-layouts.app title="Tambah Antrian" heading="Tambah Antrian Pasien">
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

        <form method="POST" action="{{ route('antrian.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="mb-1 block text-sm font-medium text-slate-700">Nama Pasien</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none"
                       placeholder="Nama lengkap pasien">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                <div class="flex gap-4 pt-1">
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="radio" name="jenis_kelamin" value="L" @checked(old('jenis_kelamin') === 'L') required
                               class="text-sky-600 focus:ring-sky-500">
                        Laki-laki
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="radio" name="jenis_kelamin" value="P" @checked(old('jenis_kelamin') === 'P')
                               class="text-sky-600 focus:ring-sky-500">
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
                    Tambah ke Antrian
                </button>
                <a href="{{ route('antrian.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
