@props(['label', 'value', 'color' => 'slate'])

@php
    $colors = [
        'sky' => 'text-sky-600',
        'amber' => 'text-amber-600',
        'blue' => 'text-blue-600',
        'green' => 'text-green-600',
        'slate' => 'text-slate-700',
    ];
    $text = $colors[$color] ?? $colors['slate'];
@endphp

<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold {{ $text }}">{{ $value }}</p>
</div>
