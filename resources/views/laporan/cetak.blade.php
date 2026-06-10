<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kunjungan — {{ $labelPeriode }}</title>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #e2e8f0;
            color: #1e293b;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Toolbar (tidak ikut tercetak) */
        .toolbar {
            position: sticky; top: 0; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; background: #fff; padding: 12px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
        }
        .toolbar p { font-size: 14px; font-weight: 500; color: #475569; }
        .btn { border: 0; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #0284c7; color: #fff; }
        .btn-print:hover { background: #0369a1; }
        .btn-close { background: #e2e8f0; color: #334155; font-weight: 500; }
        .btn-close:hover { background: #cbd5e1; }

        /* Dokumen A4 */
        .doc {
            max-width: 820px; margin: 24px auto; background: #fff;
            padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }

        /* Kop */
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 2px solid #1e293b; padding-bottom: 16px; }
        .kop .logo {
            width: 56px; height: 56px; border-radius: 12px; background: #0284c7; color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 700;
        }
        .kop h1 { font-size: 20px; letter-spacing: .03em; color: #0f172a; }
        .kop span { font-size: 12px; color: #64748b; }

        /* Judul */
        .judul { text-align: center; margin-top: 24px; }
        .judul h2 { font-size: 18px; text-transform: uppercase; letter-spacing: .05em; color: #0f172a; }
        .judul .periode { margin-top: 4px; font-size: 14px; color: #475569; }
        .judul .dicetak { font-size: 12px; color: #94a3b8; }

        /* Ringkasan */
        .ringkasan { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 28px; }
        .stat { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; padding: 12px; text-align: center; }
        .stat .label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #64748b; }
        .stat .value { font-size: 26px; font-weight: 700; margin-top: 4px; }

        /* Judul seksi */
        .section-title {
            border-left: 4px solid #0284c7; padding-left: 8px; margin: 32px 0 14px;
            font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #334155;
        }

        /* Grafik */
        .charts { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .chart-box { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
        .chart-box .t { font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 8px; }

        /* Tanda tangan */
        .ttd { margin-top: 48px; display: flex; justify-content: flex-end; }
        .ttd .box { text-align: center; font-size: 14px; }
        .ttd .space { height: 64px; }
        .ttd .nama { font-weight: 600; }
        .ttd .jab { font-size: 12px; color: #64748b; }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .doc { box-shadow: none; margin: 0; max-width: 100%; padding: 0; }
            @page { size: A4; margin: 14mm; }
            .avoid-break { break-inside: avoid; }
        }
    </style>
</head>
<body>

    {{-- Toolbar --}}
    <div class="toolbar no-print">
        <p>Pratinjau Dokumen Laporan</p>
        <div style="display:flex; gap:8px;">
            <button class="btn btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
            <button class="btn btn-close" onclick="window.close()">Tutup</button>
        </div>
    </div>

    {{-- Dokumen --}}
    <div class="doc">

        {{-- Kop laporan --}}
        <div class="kop">
            <div class="logo">A</div>
            <div>
                <h1>KLINIK AULIA MEDIKA</h1>
                <span>Sistem Informasi Rekapitulasi Kunjungan Pasien</span>
            </div>
        </div>

        {{-- Judul --}}
        <div class="judul">
            <h2>Laporan Kunjungan Pasien</h2>
            <p class="periode">Periode: <strong>{{ $labelPeriode }}</strong></p>
            <p class="dicetak">Dicetak pada {{ $dicetakPada->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        {{-- Ringkasan --}}
        <div class="ringkasan avoid-break">
            <div class="stat"><div class="label">Total Kunjungan</div><div class="value" style="color:#0369a1">{{ $ringkasan['total'] }}</div></div>
            <div class="stat"><div class="label">Laki-laki</div><div class="value" style="color:#1d4ed8">{{ $ringkasan['laki'] }}</div></div>
            <div class="stat"><div class="label">Perempuan</div><div class="value" style="color:#b45309">{{ $ringkasan['perempuan'] }}</div></div>
            <div class="stat"><div class="label">Selesai</div><div class="value" style="color:#15803d">{{ $ringkasan['selesai'] }}</div></div>
        </div>

        {{-- Visualisasi --}}
        <div class="avoid-break">
            <div class="section-title">Visualisasi Data</div>
            <div class="charts">
                <div class="chart-box">
                    <div class="t">Kunjungan per Bulan ({{ $dicetakPada->year }})</div>
                    <div id="chartPerBulan"></div>
                </div>
                <div class="chart-box">
                    <div class="t">Demografi Pasien</div>
                    <div id="chartDemografi"></div>
                </div>
            </div>
        </div>

        {{-- Tanda tangan --}}
        <div class="ttd avoid-break">
            <div class="box">
                <p>{{ $dicetakPada->translatedFormat('d F Y') }}</p>
                <p>Mengetahui,</p>
                <div class="space"></div>
                <p class="nama">( ............................... )</p>
                <p class="jab">Anissa</p>
            </div>
        </div>
    </div>

    <script>
        const perBulan = @json($perBulan);
        const demografi = @json($demografi);

        const opsiUmum = { chart: { animations: { enabled: false }, toolbar: { show: false }, fontFamily: 'inherit' } };

        // Grafik kunjungan per bulan (batang).
        new ApexCharts(document.querySelector('#chartPerBulan'), {
            ...opsiUmum,
            chart: { ...opsiUmum.chart, type: 'bar', height: 240 },
            series: [{ name: 'Kunjungan', data: Object.values(perBulan) }],
            xaxis: { categories: Object.keys(perBulan), labels: { style: { fontSize: '9px' } } },
            colors: ['#0284c7'],
            plotOptions: { bar: { borderRadius: 3, columnWidth: '60%' } },
            dataLabels: { enabled: false },
        }).render();

        // Grafik demografi (donat).
        new ApexCharts(document.querySelector('#chartDemografi'), {
            ...opsiUmum,
            chart: { ...opsiUmum.chart, type: 'donut', height: 240 },
            series: Object.values(demografi),
            labels: Object.keys(demografi),
            colors: ['#2563eb', '#d97706'],
            legend: { position: 'bottom', fontSize: '11px' },
        }).render();
    </script>
</body>
</html>
