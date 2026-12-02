@props([
    'title',
    'description',
    'badge' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-emerald-900/20 bg-tani-bg/70 px-6 py-10 text-center']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-tani-light text-tani-primary">
        @isset($icon)
            {{ $icon }}
        @else
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22v-9" />
                <path d="M12 13C12 8.5 8.5 5 4 5c0 4.5 3.5 8 8 8Z" />
                <path d="M12 13c0-4.5 3.5-8 8-8 0 4.5-3.5 8-8 8Z" />
            </svg>
        @endisset
    </div>

    @if ($badge)
        <x-badge variant="accent" class="mt-4">{{ $badge }}</x-badge>
    @endif

    <h3 class="mt-3 font-heading text-base font-semibold text-tani-ink">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm leading-relaxed text-slate-600">{{ $description }}</p>

    @isset($action)
        <div class="mt-5">
            {{ $action }}
        </div>
    @endisset
</div>
