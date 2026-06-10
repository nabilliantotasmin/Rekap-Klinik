<x-layouts.app title="Rekam Medis" heading="Rekam Medis Pasien">
    {{-- Pasien yang sedang ditangani --}}
    @if ($sedangDitangani->isNotEmpty())
        <div class="mb-8 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">Sedang Anda Tangani</h2>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($sedangDitangani as $visit)
                    <li class="flex items-center justify-between px-6 py-4">
                        <div>
                            <p class="font-medium text-slate-800">{{ $visit->pasien->nama }}</p>
                            <p class="text-xs text-slate-500">{{ $visit->pasien->jenisKelaminLabel() }} &middot; No. Antrian {{ $visit->nomor_antrian }}</p>
                        </div>
                        <a href="{{ route('riwayat.show', $visit->pasien_id) }}" class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700">Isi Rekam Medis</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pasien yang sudah memiliki rekam medis --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Pasien dengan Rekam Medis</h2>
        </div>
        @if ($semuaPasien->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada pasien yang memiliki rekam medis.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Jumlah Riwayat</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($semuaPasien as $pasien)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-800">{{ $pasien->nama }}</td>
                                <td class="px-6 py-3">{{ $pasien->jenisKelaminLabel() }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $pasien->riwayat_medis_count }}</td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('riwayat.show', $pasien->id) }}" class="font-medium text-sky-600 hover:text-sky-800">Lihat / Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
