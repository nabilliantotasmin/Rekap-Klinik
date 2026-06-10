@props(['status'])

@php
    $map = [
        'menunggu' => ['Menunggu', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'ditangani' => ['Sedang Ditangani', 'bg-blue-50 text-blue-700 ring-blue-200'],
        'selesai' => ['Selesai', 'bg-green-50 text-green-700 ring-green-200'],
    ];
    [$label, $classes] = $map[$status] ?? [ucfirst($status), 'bg-slate-50 text-slate-700 ring-slate-200'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 {{ $classes }}">
    {{ $label }}
</span>
