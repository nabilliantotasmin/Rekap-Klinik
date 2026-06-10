<x-layouts.app title="Dashboard Dokter" heading="Dashboard Dokter">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card label="Menunggu Ditangani" :value="$ringkasan['menunggu']" color="amber" />
        <x-stat-card label="Sedang Anda Tangani" :value="$ringkasan['ditangani']" color="blue" />
        <x-stat-card label="Selesai Hari Ini" :value="$ringkasan['selesai']" color="green" />
    </div>

    {{-- Pasien yang sedang ditangani oleh dokter ini --}}
    @if ($sedangDitangani->isNotEmpty())
        <div class="mt-8 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">Sedang Anda Tangani</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">No.</th>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sedangDitangani as $visit)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-slate-700">{{ $visit->nomor_antrian }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->nama }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->jenisKelaminLabel() }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('riwayat.show', $visit->pasien_id) }}" class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700">Rekam Medis</a>
                                        <form method="POST" action="{{ route('penanganan.selesai', $visit->id) }}" onsubmit="return confirm('Selesaikan penanganan pasien ini?')">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">Selesai</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Antrian menunggu untuk diterima --}}
    <div class="mt-8 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Antrian Menunggu &mdash; {{ now()->translatedFormat('l, d F Y') }}</h2>
        </div>
        @if ($antrianMenunggu->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada pasien yang menunggu saat ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">No.</th>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($antrianMenunggu as $visit)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-slate-700">{{ $visit->nomor_antrian }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->nama }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->jenisKelaminLabel() }}</td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('penanganan.terima', $visit->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700">Terima Pasien</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
