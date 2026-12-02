<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Akses Ditolak - {{ config('app.name', 'TaniCerdas') }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-tani-bg text-tani-ink antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
            <div class="w-full max-w-md rounded-2xl border border-emerald-900/10 bg-white p-8 text-center shadow-sm">
                <x-brand-logo class="justify-center" :show-subtitle="false" />

                <div class="mx-auto mt-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-tani-danger">
                    <span class="font-heading text-xl font-bold">403</span>
                </div>

                <h1 class="mt-4 font-heading text-xl font-bold text-tani-ink">Akses Tidak Diizinkan</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Anda tidak memiliki hak akses untuk membuka halaman ini. Silakan kembali ke dashboard sesuai peran akun Anda.
                </p>

                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    @auth
                        <a
                            href="{{ route(auth()->user()->dashboardRoute()) }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-tani-dark"
                        >
                            Ke Dashboard Saya
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-tani-dark"
                        >
                            Masuk
                        </a>
                    @endauth

                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-tani-ink transition hover:bg-slate-50"
                    >
                        Beranda
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
