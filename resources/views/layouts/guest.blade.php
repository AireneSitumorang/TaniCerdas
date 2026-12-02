<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Masuk' }} - {{ config('app.name', 'TaniCerdas') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-tani-bg text-tani-ink antialiased">
        <div class="flex min-h-screen flex-col justify-center px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-tani-primary text-white shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </span>
                    <div class="text-left">
                        <span class="block font-heading text-xl font-bold tracking-tight text-tani-dark">TaniCerdas</span>
                        <span class="block text-xs text-tani-muted">Asisten Pertanian Digital</span>
                    </div>
                </a>

                <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-tani-muted">
                    Solusi Cerdas untuk Pertanian yang Lebih Produktif.
                </p>
            </div>
        </div>
    </body>
</html>
