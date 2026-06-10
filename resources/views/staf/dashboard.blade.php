<x-layouts.app title="Dashboard Staf" heading="Dashboard Staf Administrasi">
    <x-slot:actions>
        <a href="{{ route('antrian.create') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">+ Tambah Antrian</a>
    </x-slot:actions>

    {{-- Kartu ringkasan antrian hari ini --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card label="Total Antrian Hari Ini" :value="$ringkasan['total']" color="sky" />
        <x-stat-card label="Menunggu" :value="$ringkasan['menunggu']" color="amber" />
        <x-stat-card label="Sedang Ditangani" :value="$ringkasan['ditangani']" color="blue" />
        <x-stat-card label="Selesai" :value="$ringkasan['selesai']" color="green" />
    </div>

    <div class="mt-8 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Antrian Hari Ini &mdash; {{ now()->translatedFormat('l, d F Y') }}</h2>
        </div>

        @if ($antrianHariIni->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada antrian untuk hari ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">No. Antrian</th>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($antrianHariIni as $visit)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-slate-700">{{ $visit->nomor_antrian }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->nama }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->jenisKelaminLabel() }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$visit->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
