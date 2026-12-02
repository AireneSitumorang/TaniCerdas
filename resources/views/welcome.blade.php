<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TaniCerdas') }} — Asisten Pertanian Digital</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-tani-bg text-tani-ink antialiased">
        @php
            $features = [
                [
                    'title' => 'Pemilihan Tanaman & Tanah',
                    'desc' => 'Panduan kecocokan komoditas berdasarkan kondisi lahan, jenis tanah, ketinggian, dan lingkungan tumbuh.',
                ],
                [
                    'title' => 'Fase Pertumbuhan & Umur',
                    'desc' => 'Pantau tahapan pertumbuhan tanaman sejak tanam hingga panen sesuai umur komoditas di lahan Anda.',
                ],
                [
                    'title' => 'Pemupukan & Perawatan',
                    'desc' => 'Panduan pemupukan dan aktivitas perawatan terstruktur berbasis referensi pertanian tepercaya.',
                ],
                [
                    'title' => 'Kalender & Pengingat',
                    'desc' => 'Jadwal aktivitas pertanian tersusun rapi agar pemupukan, penyiraman, dan pengendalian hama tidak terlewat.',
                ],
                [
                    'title' => 'Diagnosis Awal Penyakit',
                    'desc' => 'Unggah foto gejala tanaman untuk membantu mengenali penyakit atau hama serta langkah penanganannya.',
                ],
                [
                    'title' => 'Konsultasi Penyuluh & Edukasi',
                    'desc' => 'Terhubung langsung dengan penyuluh pertanian serta akses artikel edukasi budidaya yang mudah dipahami.',
                ],
            ];

            $commodities = [
                ['name' => 'Padi', 'group' => 'Tanaman Pangan', 'note' => 'Budidaya sawah, fase vegetatif hingga generatif, pengendalian wereng & blas.'],
                ['name' => 'Jagung', 'group' => 'Tanaman Pangan', 'note' => 'Kebutuhan tanah gembur, pemupukan berimbang N-P-K, perawatan tongkol.'],
                ['name' => 'Jeruk', 'group' => 'Hortikultura Buah', 'note' => 'Pemangkasan tajuk, pemupukan berkala, serta pencegahan hama kutu & CVPD.'],
                ['name' => 'Cabai', 'group' => 'Hortikultura Sayur', 'note' => 'Pengaturan drainase, pemupukan fase berbunga, penanganan antraknosa & keriting daun.'],
                ['name' => 'Terong Belanda', 'group' => 'Hortikultura Dataran Tinggi', 'note' => 'Kesesuaian iklim sejuk, pemeliharaan batang produktif, dan panduan panen buah.'],
                ['name' => 'Kopi', 'group' => 'Tanaman Perkebunan', 'note' => 'Naungan lahan, pemangkasan bentuk & produksi, pengendalian penggerek buah kopi.'],
            ];

            $roles = [
                [
                    'role' => 'Petani',
                    'badge' => 'Pengguna Utama',
                    'desc' => 'Kelola data lahan, pantau umur dan fase tanaman, ikuti kalender perawatan, unggah foto gejala, serta konsultasi dengan penyuluh.',
                ],
                [
                    'role' => 'Penyuluh Pertanian',
                    'badge' => 'Pendamping Lapangan',
                    'desc' => 'Terima pertanyaan petani, berikan jawaban dan rekomendasi penanganan terarah, serta kelola status dan riwayat konsultasi.',
                ],
                [
                    'role' => 'Admin',
                    'badge' => 'Pengelola Pengetahuan',
                    'desc' => 'Kelola data tanaman, varietas, kebutuhan tanah, fase tumbuh, dosis pupuk bereferensi, penyakit, artikel edukasi, dan pengguna.',
                ],
            ];
        @endphp

        <header class="sticky top-0 z-30 border-b border-emerald-900/10 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="focus:outline-none">
                    <x-brand-logo size="sm" />
                </a>

                <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                    <a href="#fitur" class="transition hover:text-tani-primary">Fitur</a>
                    <a href="#komoditas" class="transition hover:text-tani-primary">Komoditas</a>
                    <a href="#peran" class="transition hover:text-tani-primary">Peran Pengguna</a>
                </nav>

                <div class="hidden items-center gap-2.5 md:flex">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-tani-dark"
                        >
                            Buka Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-tani-ink transition hover:bg-slate-50"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-tani-ink transition hover:border-tani-primary/40 hover:text-tani-primary"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-tani-dark"
                        >
                            Daftar Petani
                        </a>
                    @endauth
                </div>

                <button
                    type="button"
                    data-mobile-nav-toggle
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-tani-ink hover:bg-tani-bg md:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div data-mobile-nav-menu class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
                <div class="flex flex-col gap-3 text-sm font-medium text-slate-700">
                    <a href="#fitur" class="rounded-lg px-2 py-1.5 hover:bg-tani-bg">Fitur</a>
                    <a href="#komoditas" class="rounded-lg px-2 py-1.5 hover:bg-tani-bg">Komoditas</a>
                    <a href="#peran" class="rounded-lg px-2 py-1.5 hover:bg-tani-bg">Peran Pengguna</a>
                </div>
                <div class="mt-4 flex flex-col gap-2 border-t border-slate-200 pt-4">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-4 py-2.5 text-sm font-semibold text-white"
                        >
                            Buka Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-tani-ink"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-tani-ink"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-4 py-2.5 text-sm font-semibold text-white"
                        >
                            Daftar Petani
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <section class="relative overflow-hidden border-b border-emerald-900/10 bg-white">
                <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-7">
                        <x-badge variant="green">Sistem Asisten Pertanian Digital</x-badge>

                        <h1 class="mt-4 font-heading text-3xl leading-tight font-bold tracking-tight text-tani-dark sm:text-4xl lg:text-5xl">
                            Kelola Lahan, Siklus Tanam, dan Perawatan Tanaman Secara Terstruktur
                        </h1>

                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                            TaniCerdas membantu petani memilih komoditas sesuai kondisi lahan, memantau fase pertumbuhan berdasarkan umur tanaman, menjadwalkan pemupukan dan perawatan, serta berkonsultasi dengan penyuluh pertanian.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                            @auth
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-tani-dark"
                                >
                                    Masuk ke Dashboard Saya
                                </a>
                            @else
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-tani-primary px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-tani-dark"
                                >
                                    Daftar Akun Petani
                                </a>
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-tani-ink transition hover:border-tani-primary/40 hover:text-tani-primary"
                                >
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-emerald-900/10 bg-tani-bg p-6 shadow-sm">
                            <div class="flex items-center justify-between border-b border-emerald-900/10 pb-4">
                                <div>
                                    <p class="text-xs font-semibold tracking-wider text-tani-muted uppercase">Alur Kerja Terpadu</p>
                                    <h2 class="mt-1 font-heading text-lg font-bold text-tani-ink">Pendampingan Budidaya</h2>
                                </div>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-tani-light text-tani-primary">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22v-9" />
                                        <path d="M12 13C12 8.5 8.5 5 4 5c0 4.5 3.5 8 8 8Z" />
                                        <path d="M12 13c0-4.5 3.5-8 8-8 0 4.5-3.5 8-8 8Z" />
                                    </svg>
                                </span>
                            </div>

                            <ol class="mt-5 space-y-3.5 text-sm">
                                <li class="flex items-start gap-3 rounded-2xl bg-white p-3.5 border border-emerald-900/5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tani-primary text-xs font-bold text-white">1</span>
                                    <div>
                                        <p class="font-semibold text-tani-ink">Catat Lahan & Pilih Tanaman</p>
                                        <p class="mt-0.5 text-xs text-slate-600">Sesuaikan komoditas dengan karakter tanah dan kondisi lahan.</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3 rounded-2xl bg-white p-3.5 border border-emerald-900/5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tani-primary text-xs font-bold text-white">2</span>
                                    <div>
                                        <p class="font-semibold text-tani-ink">Ikuti Fase & Kalender Perawatan</p>
                                        <p class="mt-0.5 text-xs text-slate-600">Pantau umur tanam, jadwal pemupukan, dan pengingat rutin.</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3 rounded-2xl bg-white p-3.5 border border-emerald-900/5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tani-accent text-xs font-bold text-tani-ink">3</span>
                                    <div>
                                        <p class="font-semibold text-tani-ink">Deteksi Gejala & Konsultasi</p>
                                        <p class="mt-0.5 text-xs text-slate-600">Lakukan diagnosis awal foto dan diskusi dengan penyuluh.</p>
                                    </div>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <x-badge variant="green">Fitur Utama</x-badge>
                    <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink sm:text-3xl">
                        Dirancang Praktis dan Mudah Dipahami Petani
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Setiap modul disusun terstruktur untuk mendukung keputusan budidaya sehari-hari di lapangan.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($features as $feature)
                        <article class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs transition hover:border-tani-primary/35">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-tani-light text-tani-primary">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </div>
                            <h3 class="mt-4 font-heading text-lg font-semibold text-tani-ink">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="komoditas" class="border-y border-emerald-900/10 bg-white">
                <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div class="max-w-2xl">
                            <x-badge variant="accent">Komoditas Awal</x-badge>
                            <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink sm:text-3xl">
                                Enam Tanaman Fokus Pertama TaniCerdas
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                                Dilengkapi panduan karakteristik, kebutuhan tanah, fase tumbuh, pemupukan, hama penyakit, hingga panen berbasis referensi tepercaya.
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($commodities as $item)
                            <div class="rounded-2xl border border-emerald-900/10 bg-tani-bg p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-heading text-lg font-bold text-tani-dark">{{ $item['name'] }}</h3>
                                    <x-badge variant="green">{{ $item['group'] }}</x-badge>
                                </div>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $item['note'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="peran" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <x-badge variant="green">Ekosistem Pengguna</x-badge>
                    <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink sm:text-3xl">
                        Satu Platform untuk Petani, Penyuluh, dan Pengelola Data
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">
                    @foreach ($roles as $roleItem)
                        <div class="flex flex-col justify-between rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs">
                            <div>
                                <x-badge variant="neutral">{{ $roleItem['badge'] }}</x-badge>
                                <h3 class="mt-3 font-heading text-xl font-bold text-tani-ink">{{ $roleItem['role'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $roleItem['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @guest
                    <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-3xl bg-tani-dark p-6 text-white sm:flex-row sm:items-center sm:p-8">
                        <div>
                            <h3 class="font-heading text-xl font-bold">Siap mulai mengelola pertanian lebih terencana?</h3>
                            <p class="mt-1 text-sm text-emerald-100">Buat akun petani gratis atau masuk untuk mengakses dashboard Anda.</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-3">
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center rounded-xl bg-tani-accent px-5 py-2.5 text-sm font-semibold text-tani-ink transition hover:bg-tani-accent-dark hover:text-white"
                            >
                                Daftar Sekarang
                            </a>
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20"
                            >
                                Masuk
                            </a>
                        </div>
                    </div>
                @endguest
            </section>
        </main>

        <footer class="border-t border-emerald-900/10 bg-white">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-600 sm:flex-row sm:px-6 lg:px-8">
                <x-brand-logo size="sm" />
                <div class="flex flex-wrap items-center gap-5 text-xs font-medium sm:text-sm">
                    <a href="{{ route('home') }}" class="hover:text-tani-primary">Beranda</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-tani-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-tani-primary">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-tani-primary">Daftar</a>
                    @endauth
                </div>
                <p class="text-xs text-tani-muted">&copy; {{ date('Y') }} TaniCerdas. Asisten Pertanian Digital.</p>
            </div>
        </footer>
    </body>
</html>
