<x-layouts.app title="Dashboard Admin" heading="Dashboard Pemilik Klinik">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-stat-card label="Kunjungan Hari Ini" :value="$ringkasan['kunjungan_hari_ini']" color="sky" />
        <x-stat-card label="Menunggu Ditangani" :value="$ringkasan['menunggu']" color="amber" />
        <x-stat-card label="Selesai Hari Ini" :value="$ringkasan['selesai']" color="green" />
        <x-stat-card label="Total Pasien" :value="$ringkasan['total_pasien']" color="blue" />
        <x-stat-card label="Akun Dokter" :value="$ringkasan['akun_dokter']" color="slate" />
        <x-stat-card label="Akun Staf" :value="$ringkasan['akun_staf']" color="slate" />
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('akun.index') }}" class="rounded-2xl bg-white p-5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:ring-sky-300">
            Kelola Akun &rarr;
        </a>
        <a href="{{ route('laporan.index') }}" class="rounded-2xl bg-white p-5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:ring-sky-300">
            Laporan Kunjungan &rarr;
        </a>
        <a href="{{ route('antrian.index') }}" class="rounded-2xl bg-white p-5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:ring-sky-300">
            Antrian Pasien &rarr;
        </a>
        <a href="{{ route('riwayat.pasien') }}" class="rounded-2xl bg-white p-5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:ring-sky-300">
            Rekam Medis &rarr;
        </a>
    </div>
</x-layouts.app>
