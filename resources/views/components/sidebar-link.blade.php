@props([
    'href',
    'active' => false,
])

@php
    $classes = $active
        ? 'bg-tani-light text-tani-dark font-semibold border-emerald-200 shadow-2xs'
        : 'text-slate-600 border-transparent hover:bg-tani-bg hover:text-tani-dark font-medium';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => "flex items-center gap-3 rounded-xl border px-3.5 py-2.5 text-sm transition {$classes}"]) }}
>
    @isset($icon)
        <span class="shrink-0 {{ $active ? 'text-tani-primary' : 'text-slate-400' }}">
            {{ $icon }}
        </span>
    @endisset
    <span class="truncate">{{ $slot }}</span>
</a>
