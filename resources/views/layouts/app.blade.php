<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} - {{ config('app.name', 'TaniCerdas') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-tani-bg text-tani-ink antialiased">
        @php
            $user = auth()->user();
            $plannedModules = match ($user?->role?->value) {
                'admin' => [
                    ['label' => 'Master Tanaman & Komoditas', 'stage' => 'Tahap 4'],
                    ['label' => 'Manajemen Penyakit & Hama', 'stage' => 'Tahap 4'],
                    ['label' => 'Kelola Pengguna & Penyuluh', 'stage' => 'Tahap 8'],
                    ['label' => 'Artikel Edukasi Pertanian', 'stage' => 'Tahap 8'],
                ],
                'penyuluh' => [
                    ['label' => 'Antrean Konsultasi Petani', 'stage' => 'Tahap 7'],
                    ['label' => 'Riwayat Penanganan', 'stage' => 'Tahap 7'],
                    ['label' => 'Artikel Edukasi', 'stage' => 'Tahap 8'],
                ],
                default => [
                    ['label' => 'Lahan & Siklus Tanam', 'stage' => 'Tahap 5'],
                    ['label' => 'Kalender & Pengingat', 'stage' => 'Tahap 6'],
                    ['label' => 'Diagnosis Penyakit Foto', 'stage' => 'Tahap 7'],
                    ['label' => 'Konsultasi Penyuluh', 'stage' => 'Tahap 7'],
                    ['label' => 'Artikel Edukasi', 'stage' => 'Tahap 8'],
                ],
            };
        @endphp

        <div class="flex min-h-screen">
            <div
                data-sidebar-backdrop
                class="fixed inset-0 z-30 hidden bg-slate-900/40 backdrop-blur-[1px] lg:hidden"
                aria-hidden="true"
            ></div>

            <aside
                data-app-sidebar
                class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-emerald-900/10 bg-white transition-transform duration-200 ease-out lg:static lg:translate-x-0"
                aria-label="Navigasi Utama"
            >
                <div class="flex h-16 items-center justify-between border-b border-slate-200/80 px-5">
                    <a href="{{ route('home') }}" class="focus:outline-none">
                        <x-brand-logo size="sm" />
                    </a>
                    <button
                        type="button"
                        data-sidebar-close
                        class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-tani-ink lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 space-y-6 overflow-y-auto px-4 py-5">
                    <div>
                        <p class="px-3 text-[11px] font-semibold tracking-wider text-tani-muted uppercase">Menu Utama</p>
                        <nav class="mt-2 space-y-1.5">
                            @if ($user)
                                <x-sidebar-link
                                    :href="route($user->dashboardRoute())"
                                    :active="request()->routeIs('petani.dashboard', 'penyuluh.dashboard', 'admin.dashboard')"
                                >
                                    <x-slot:icon>
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="7" height="9" x="3" y="3" rx="1" />
                                            <rect width="7" height="5" x="14" y="3" rx="1" />
                                            <rect width="7" height="9" x="14" y="12" rx="1" />
                                            <rect width="7" height="5" x="3" y="16" rx="1" />
                                        </svg>
                                    </x-slot:icon>
                                    Dashboard {{ $user->role->label() }}
                                </x-sidebar-link>
                            @endif

                            <x-sidebar-link :href="route('home')" :active="request()->routeIs('home')">
                                <x-slot:icon>
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                        <polyline points="9 22 9 12 15 12 15 22" />
                                    </svg>
                                </x-slot:icon>
                                Beranda TaniCerdas
                            </x-sidebar-link>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 text-[11px] font-semibold tracking-wider text-tani-muted uppercase">Modul Bertahap</p>
                        <ul class="mt-2 space-y-1.5">
                            @foreach ($plannedModules as $module)
                                <li class="flex items-center justify-between gap-2 rounded-xl border border-slate-100 bg-tani-bg/70 px-3.5 py-2 text-xs text-slate-500">
                                    <span class="truncate font-medium">{{ $module['label'] }}</span>
                                    <span class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-tani-muted border border-slate-200">
                                        {{ $module['stage'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                @if ($user)
                    <div class="border-t border-slate-200/80 p-4">
                        <div class="rounded-xl bg-tani-bg p-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-sm font-semibold text-tani-ink">{{ $user->name }}</p>
                                <x-badge variant="green">{{ $user->role->label() }}</x-badge>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-tani-muted">{{ $user->email }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button
                                type="submit"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-tani-ink transition hover:border-red-200 hover:bg-red-50 hover:text-tani-danger"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                @endif
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-20 border-b border-emerald-900/10 bg-white/95 backdrop-blur">
                    <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <button
                                type="button"
                                data-sidebar-open
                                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-tani-ink hover:bg-tani-bg lg:hidden"
                                aria-label="Buka menu"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="4" x2="20" y1="12" y2="12" />
                                    <line x1="4" x2="20" y1="6" y2="6" />
                                    <line x1="4" x2="20" y1="18" y2="18" />
                                </svg>
                            </button>
                            <div class="min-w-0">
                                <h1 class="truncate font-heading text-lg font-bold text-tani-ink sm:text-xl">{{ $title }}</h1>
                                @if ($subtitle)
                                    <p class="hidden truncate text-xs text-tani-muted sm:block">{{ $subtitle }}</p>
                                @endif
                            </div>
                        </div>

                        @if ($user)
                            <div class="flex shrink-0 items-center gap-3">
                                <x-badge variant="green" class="hidden sm:inline-flex">{{ $user->role->label() }}</x-badge>
                                <span class="hidden text-sm font-medium text-tani-ink md:inline">{{ $user->name }}</span>
                                <a
                                    href="{{ route('home') }}"
                                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-tani-ink transition hover:border-tani-primary/40 hover:text-tani-primary sm:text-sm"
                                >
                                    Beranda
                                </a>
                            </div>
                        @endif
                    </div>
                </header>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-6xl space-y-6">
                        @if (session('status') || session('success'))
                            <div class="rounded-2xl border border-emerald-200 bg-tani-light px-4 py-3 text-sm font-medium text-tani-dark">
                                {{ session('status') ?? session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-tani-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>

                <footer class="border-t border-slate-200/80 bg-white px-4 py-4 text-center text-xs text-tani-muted sm:px-6 lg:px-8">
                    TaniCerdas — Sistem Asisten Pertanian Digital
                </footer>
            </div>
        </div>
    </body>
</html>
