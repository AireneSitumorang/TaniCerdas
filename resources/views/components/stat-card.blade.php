@props([
    'label',
    'value',
    'description' => null,
    'tone' => 'green',
])

@php
    $iconBg = match ($tone) {
        'accent' => 'bg-tani-accent/15 text-tani-accent-dark',
        'info' => 'bg-blue-50 text-tani-info',
        'warning' => 'bg-amber-50 text-amber-700',
        default => 'bg-tani-light text-tani-primary',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-xs transition hover:border-tani-primary/30']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold tracking-wide text-tani-muted uppercase">{{ $label }}</p>
            <p class="mt-2 font-heading text-2xl font-bold text-tani-ink">{{ $value }}</p>
            @if ($description)
                <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $description }}</p>
            @endif
        </div>
        @isset($icon)
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}">
                {{ $icon }}
            </div>
        @endisset
    </div>
</div>
