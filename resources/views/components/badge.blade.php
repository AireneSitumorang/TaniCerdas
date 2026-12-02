@props([
    'variant' => 'green',
])

@php
    $styles = match ($variant) {
        'dark' => 'bg-tani-dark text-white',
        'accent' => 'bg-tani-accent/20 text-tani-accent-dark border border-tani-accent/40',
        'info' => 'bg-blue-50 text-tani-info border border-blue-200',
        'warning' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'danger' => 'bg-red-50 text-tani-danger border border-red-200',
        'neutral' => 'bg-slate-100 text-slate-700 border border-slate-200',
        default => 'bg-tani-light text-tani-dark border border-emerald-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {$styles}"]) }}>
    {{ $slot }}
</span>
