<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Beranda' }} — Klinik Aulia Medika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    @php($user = auth()->user())

    <nav x-data="{ open: false }" class="bg-white shadow-sm ring-1 ring-slate-200">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-8">
                    @php($beranda = $user->isAdmin() ? route('admin.dashboard') : ($user->isDokter() ? route('dokter.dashboard') : route('staf.dashboard')))
                    <a href="{{ $beranda }}"
                       class="flex items-center gap-2 font-bold text-slate-900">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-600 text-white">A</span>
                        <span class="hidden sm:inline">Klinik Aulia Medika</span>
                    </a>

                    {{-- Navigasi desktop, tautan berbeda sesuai peran --}}
                    <div class="hidden items-center gap-1 md:flex">
                        @php($nav = 'rounded-lg px-3 py-2 text-sm font-medium transition')
                        @php($active = 'bg-sky-50 text-sky-700')
                        @php($idle = 'text-slate-600 hover:bg-slate-100')

                        @if ($user->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="{{ $nav }} {{ request()->routeIs('admin.dashboard') ? $active : $idle }}">Dashboard</a>
                            <a href="{{ route('antrian.index') }}" class="{{ $nav }} {{ request()->routeIs('antrian.*') ? $active : $idle }}">Antrian Pasien</a>
                            <a href="{{ route('riwayat.pasien') }}" class="{{ $nav }} {{ request()->routeIs('riwayat.*') ? $active : $idle }}">Rekam Medis</a>
                            <a href="{{ route('laporan.index') }}" class="{{ $nav }} {{ request()->routeIs('laporan.*') ? $active : $idle }}">Laporan</a>
                            <a href="{{ route('akun.index') }}" class="{{ $nav }} {{ request()->routeIs('akun.*') ? $active : $idle }}">Kelola Akun</a>
                        @elseif ($user->isStaf())
                            <a href="{{ route('staf.dashboard') }}" class="{{ $nav }} {{ request()->routeIs('staf.dashboard') ? $active : $idle }}">Dashboard</a>
                            <a href="{{ route('antrian.index') }}" class="{{ $nav }} {{ request()->routeIs('antrian.*') ? $active : $idle }}">Antrian Pasien</a>
                            <a href="{{ route('laporan.index') }}" class="{{ $nav }} {{ request()->routeIs('laporan.*') ? $active : $idle }}">Laporan</a>
                        @else
                            <a href="{{ route('dokter.dashboard') }}" class="{{ $nav }} {{ request()->routeIs('dokter.dashboard') ? $active : $idle }}">Dashboard</a>
                            <a href="{{ route('riwayat.pasien') }}" class="{{ $nav }} {{ request()->routeIs('riwayat.*') ? $active : $idle }}">Rekam Medis</a>
                            <a href="{{ route('laporan.index') }}" class="{{ $nav }} {{ request()->routeIs('laporan.*') ? $active : $idle }}">Laporan</a>
                        @endif
                    </div>
                </div>

                {{-- Menu kanan: identitas & logout --}}
                <div class="hidden items-center gap-3 md:flex">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->isAdmin() ? 'Admin / Pemilik Klinik' : ($user->isDokter() ? 'Dokter' : 'Staf Administrasi') }}</p>
                    </div>
                    @if ($user->isAdmin())
                        <a href="{{ route('password.edit') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Ganti Sandi</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-900">Keluar</button>
                    </form>
                </div>

                {{-- Tombol menu mobile --}}
                <button @click="open = !open" class="md:hidden rounded-lg p-2 text-slate-600 hover:bg-slate-100" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            {{-- Navigasi mobile --}}
            <div x-show="open" x-cloak class="space-y-1 border-t border-slate-200 py-3 md:hidden">
                @if ($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('antrian.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Antrian Pasien</a>
                    <a href="{{ route('riwayat.pasien') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Rekam Medis</a>
                    <a href="{{ route('laporan.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Laporan</a>
                    <a href="{{ route('akun.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Kelola Akun</a>
                @elseif ($user->isStaf())
                    <a href="{{ route('staf.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('antrian.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Antrian Pasien</a>
                    <a href="{{ route('laporan.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Laporan</a>
                @else
                    <a href="{{ route('dokter.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('riwayat.pasien') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Rekam Medis</a>
                    <a href="{{ route('laporan.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Laporan</a>
                @endif
                @if ($user->isAdmin())
                    <a href="{{ route('password.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Ganti Sandi</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="px-3 pt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-900">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700 ring-1 ring-green-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">{{ $heading ?? ($title ?? '') }}</h1>
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>

        {{ $slot }}
    </main>

    {{-- Alpine.js untuk interaksi navbar (toggle menu mobile) --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('scripts')
</body>
</html>
