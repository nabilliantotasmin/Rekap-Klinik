<x-layouts.app title="Laporan Kunjungan" heading="Laporan Kunjungan Pasien">
    @push('head')
        {{-- ApexCharts via CDN (dikonfirmasi dengan pengguna, paling ringan tanpa build step) --}}
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    @endpush

    {{-- Filter periode: mingguan, bulanan, tahunan --}}
    <div class="mb-6 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="periode" class="mb-1 block text-sm font-medium text-slate-700">Periode</label>
                <select id="periode" name="periode"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
                    <option value="minggu" @selected($periode === 'minggu')>Mingguan</option>
                    <option value="bulan" @selected($periode === 'bulan')>Bulanan</option>
                    <option value="tahun" @selected($periode === 'tahun')>Tahunan</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Terapkan</button>

            {{-- Tombol cetak/unduh, ukuran disamakan dengan tombol Terapkan --}}
            <a href="{{ route('laporan.cetak', ['periode' => $periode]) }}" target="_blank"
               class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Cetak / Unduh PDF</a>

            <p class="ml-auto self-center text-sm text-slate-500">Menampilkan: <span class="font-semibold text-slate-700">{{ $labelPeriode }}</span></p>
        </form>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card label="Total Kunjungan" :value="$ringkasan['total']" color="sky" />
        <x-stat-card label="Pasien Laki-laki" :value="$ringkasan['laki']" color="blue" />
        <x-stat-card label="Pasien Perempuan" :value="$ringkasan['perempuan']" color="amber" />
        <x-stat-card label="Kunjungan Selesai" :value="$ringkasan['selesai']" color="green" />
    </div>

    {{-- Grafik --}}
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h2 class="mb-4 font-semibold text-slate-800">Jumlah Kunjungan per Bulan ({{ now()->year }})</h2>
            <div id="chartPerBulan"></div>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-4 font-semibold text-slate-800">Demografi Pasien</h2>
            <div id="chartDemografi"></div>
        </div>
    </div>

    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 font-semibold text-slate-800">5 Diagnosa Terbanyak ({{ $labelPeriode }})</h2>
        @if (empty($penyakitTerbanyak))
            <p class="py-6 text-center text-sm text-slate-500">Belum ada data rekam medis pada periode ini.</p>
        @else
            <div id="chartPenyakit"></div>
        @endif
    </div>

    {{-- Tabel rincian kunjungan --}}
    <div class="mt-6 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Rincian Kunjungan</h2>
        </div>
        @if ($kunjungan->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada kunjungan pada periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">No.</th>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($kunjungan as $visit)
                            <tr>
                                <td class="px-6 py-3 text-slate-600">{{ $visit->tanggal_kunjungan->translatedFormat('d M Y') }}</td>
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

    @push('scripts')
    <script>
        // Data dari controller dikirim ke JavaScript dengan aman (di-encode JSON oleh Blade).
        const perBulan = @json($perBulan);
        const demografi = @json($demografi);
        const penyakit = @json($penyakitTerbanyak);

        // Grafik 1: kunjungan per bulan (batang).
        new ApexCharts(document.querySelector('#chartPerBulan'), {
            chart: { type: 'bar', height: 320, toolbar: { show: false } },
            series: [{ name: 'Kunjungan', data: Object.values(perBulan) }],
            xaxis: { categories: Object.keys(perBulan) },
            colors: ['#0284c7'],
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            dataLabels: { enabled: false },
        }).render();

        // Grafik 2: demografi jenis kelamin (donat).
        new ApexCharts(document.querySelector('#chartDemografi'), {
            chart: { type: 'donut', height: 320 },
            series: Object.values(demografi),
            labels: Object.keys(demografi),
            colors: ['#2563eb', '#d97706'],
            legend: { position: 'bottom' },
        }).render();

        // Grafik 3: diagnosa terbanyak (batang horizontal) — hanya jika ada data.
        const elPenyakit = document.querySelector('#chartPenyakit');
        if (elPenyakit && Object.keys(penyakit).length > 0) {
            new ApexCharts(elPenyakit, {
                chart: { type: 'bar', height: 300, toolbar: { show: false } },
                series: [{ name: 'Jumlah Kasus', data: Object.values(penyakit) }],
                xaxis: { categories: Object.keys(penyakit) },
                colors: ['#0d9488'],
                plotOptions: { bar: { borderRadius: 4, horizontal: true } },
                dataLabels: { enabled: true },
            }).render();
        }
    </script>
    @endpush
</x-layouts.app>
