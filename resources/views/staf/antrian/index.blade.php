<x-layouts.app title="Antrian Pasien" heading="Antrian Pasien">
    <x-slot:actions>
        <a href="{{ route('antrian.create') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">+ Tambah Antrian</a>
    </x-slot:actions>

    <div class="mb-6 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
        <form method="GET" action="{{ route('antrian.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="{{ $tanggal }}"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 focus:outline-none">
            </div>
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Tampilkan</button>
        </form>
    </div>

    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @if ($antrian->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada antrian pada tanggal ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">No.</th>
                            <th class="px-6 py-3">Nama Pasien</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Dokter Penangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($antrian as $visit)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-slate-700">{{ $visit->nomor_antrian }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->nama }}</td>
                                <td class="px-6 py-3">{{ $visit->pasien->jenisKelaminLabel() }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$visit->status" /></td>
                                <td class="px-6 py-3 text-slate-500">{{ $visit->dokter?->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
