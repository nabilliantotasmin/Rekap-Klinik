<x-layouts.app title="Rekam Medis Pasien" :heading="'Rekam Medis: ' . $pasien->nama">
    <x-slot:actions>
        <a href="{{ route('riwayat.pasien') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">&larr; Kembali</a>
    </x-slot:actions>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Form tambah rekam medis --}}
        <div class="lg:col-span-1">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-1 font-semibold text-slate-800">Tambah Catatan Baru</h2>
                <p class="mb-4 text-xs text-slate-500">
                    Pasien: {{ $pasien->nama }} ({{ $pasien->jenisKelaminLabel() }})
                </p>

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('riwayat.store', $pasien->id) }}" class="space-y-3">
                    @csrf
                    {{-- Kaitkan ke kunjungan aktif bila pasien sedang ditangani --}}
                    @if ($kunjunganAktif)
                        <input type="hidden" name="kunjungan_id" value="{{ $kunjunganAktif->id }}">
                    @endif

                    <div>
                        <label for="keluhan" class="mb-1 block text-sm font-medium text-slate-700">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('keluhan') }}</textarea>
                    </div>
                    <div>
                        <label for="diagnosa" class="mb-1 block text-sm font-medium text-slate-700">Diagnosa <span class="text-red-500">*</span></label>
                        <input id="diagnosa" name="diagnosa" type="text" value="{{ old('diagnosa') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                    </div>
                    <div>
                        <label for="tindakan" class="mb-1 block text-sm font-medium text-slate-700">Tindakan</label>
                        <textarea id="tindakan" name="tindakan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('tindakan') }}</textarea>
                    </div>
                    <div>
                        <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">{{ old('catatan') }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Simpan Rekam Medis</button>
                </form>
            </div>
        </div>

        {{-- Daftar riwayat medis --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="font-semibold text-slate-800">Riwayat Medis ({{ $riwayat->count() }})</h2>
                </div>

                @if ($riwayat->isEmpty())
                    <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada riwayat medis untuk pasien ini.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($riwayat as $item)
                            <li class="px-6 py-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="text-xs text-slate-500">{{ $item->created_at->translatedFormat('d F Y, H:i') }} &middot; {{ $item->dokter?->name ?? '—' }}</p>
                                        <p class="mt-1 font-semibold text-slate-800">Diagnosa: {{ $item->diagnosa }}</p>
                                        @if ($item->keluhan)<p class="mt-1 text-sm text-slate-600"><span class="font-medium">Keluhan:</span> {{ $item->keluhan }}</p>@endif
                                        @if ($item->tindakan)<p class="text-sm text-slate-600"><span class="font-medium">Tindakan:</span> {{ $item->tindakan }}</p>@endif
                                        @if ($item->catatan)<p class="text-sm text-slate-600"><span class="font-medium">Catatan:</span> {{ $item->catatan }}</p>@endif
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ route('riwayat.edit', $item->id) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-200">Ubah</a>
                                        <form method="POST" action="{{ route('riwayat.destroy', $item->id) }}" onsubmit="return confirm('Hapus catatan rekam medis ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-100">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
