<x-layouts.app title="Ubah Rekam Medis" heading="Ubah Rekam Medis">
    <x-slot:actions>
        <a href="{{ route('riwayat.show', $riwayat->pasien_id) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">&larr; Kembali</a>
    </x-slot:actions>

    <div class="max-w-2xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <p class="mb-4 text-sm text-slate-500">Pasien: <span class="font-medium text-slate-700">{{ $riwayat->pasien->nama }}</span></p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('riwayat.update', $riwayat->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="keluhan" class="mb-1 block text-sm font-medium text-slate-700">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('keluhan', $riwayat->keluhan) }}</textarea>
            </div>
            <div>
                <label for="diagnosa" class="mb-1 block text-sm font-medium text-slate-700">Diagnosa <span class="text-red-500">*</span></label>
                <input id="diagnosa" name="diagnosa" type="text" value="{{ old('diagnosa', $riwayat->diagnosa) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>
            <div>
                <label for="tindakan" class="mb-1 block text-sm font-medium text-slate-700">Tindakan</label>
                <textarea id="tindakan" name="tindakan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('tindakan', $riwayat->tindakan) }}</textarea>
            </div>
            <div>
                <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea id="catatan" name="catatan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('catatan', $riwayat->catatan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
                <a href="{{ route('riwayat.show', $riwayat->pasien_id) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
