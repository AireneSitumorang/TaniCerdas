<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Dashboard {{ $roleLabel }} - {{ config('app.name', 'TaniCerdas') }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-tani-bg text-tani-ink antialiased">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
            <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-center">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-tani-light px-3 py-1 text-xs font-semibold text-tani-dark">
                            {{ $roleLabel }}
                        </span>
                        <h1 class="mt-2 font-heading text-2xl font-bold text-tani-ink">
                            Selamat datang, {{ auth()->user()->name }}
                        </h1>
                        <p class="mt-1 text-sm text-tani-muted">
                            Autentikasi dan pembatasan hak akses peran telah aktif. Layout dashboard lengkap akan dibangun pada langkah berikutnya.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-tani-ink transition hover:bg-slate-50"
                        >
                            Keluar
                        </button>
                    </form>
                </div>

                <dl class="mt-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                    <div class="rounded-xl bg-tani-bg p-4">
                        <dt class="text-xs font-medium text-tani-muted">Email</dt>
                        <dd class="mt-1 font-semibold text-tani-ink">{{ auth()->user()->email }}</dd>
                    </div>
                    <div class="rounded-xl bg-tani-bg p-4">
                        <dt class="text-xs font-medium text-tani-muted">Peran</dt>
                        <dd class="mt-1 font-semibold text-tani-ink">{{ auth()->user()->role->label() }}</dd>
                    </div>
                    <div class="rounded-xl bg-tani-bg p-4">
                        <dt class="text-xs font-medium text-tani-muted">Status Akun</dt>
                        <dd class="mt-1 font-semibold text-tani-primary">Aktif</dd>
                    </div>
                </dl>
            </div>
        </div>
    </body>
</html>
