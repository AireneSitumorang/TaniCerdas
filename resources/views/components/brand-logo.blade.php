@props([
    'size' => 'md',
    'showSubtitle' => true,
])

@php
    $boxClass = match ($size) {
        'sm' => 'h-9 w-9 rounded-lg',
        'lg' => 'h-12 w-12 rounded-2xl',
        default => 'h-10 w-10 rounded-xl',
    };

    $iconClass = match ($size) {
        'sm' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
        default => 'h-5 w-5',
    };

    $titleClass = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <span class="flex {{ $boxClass }} shrink-0 items-center justify-center bg-tani-primary text-white shadow-sm">
        <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
        </svg>
    </span>
    <span class="text-left leading-tight">
        <span class="block font-heading {{ $titleClass }} font-bold tracking-tight text-tani-dark">TaniCerdas</span>
        @if ($showSubtitle)
            <span class="block text-xs font-medium text-tani-muted">Asisten Pertanian Digital</span>
        @endif
    </span>
</div>
