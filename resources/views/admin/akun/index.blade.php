<x-layouts.app title="Kelola Akun" heading="Kelola Akun Pengguna">
    <x-slot:actions>
        <a href="{{ route('akun.create') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">+ Tambah Akun</a>
    </x-slot:actions>

    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @if ($akun->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada akun dokter atau staf. Klik "Tambah Akun" untuk membuat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Nama Pengguna</th>
                            <th class="px-6 py-3">Peran</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($akun as $a)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-800">{{ $a->name }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $a->username }}</td>
                                <td class="px-6 py-3">
                                    @if ($a->isDokter())
                                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-blue-200">Dokter</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-amber-200">Staf Administrasi</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-slate-500">{{ $a->email ?? '—' }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('akun.reset', $a) }}"
                                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-sky-700 ring-1 ring-sky-200 hover:bg-sky-50">Reset Sandi</a>
                                        <form method="POST" action="{{ route('akun.destroy', $a) }}"
                                              onsubmit="return confirm('Hapus akun {{ $a->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-700 ring-1 ring-red-200 hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>
