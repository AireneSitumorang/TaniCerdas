<x-app-layout
    title="Dashboard Penyuluh Pertanian"
    subtitle="Ringkasan pendampingan petani dan kesiapan layanan konsultasi."
>
    <section class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <x-badge variant="green">Penyuluh Pertanian</x-badge>
                <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink">
                    Selamat bertugas, {{ $user->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Panel ini digunakan untuk memantau pertanyaan petani, memberikan rekomendasi penanganan, dan melihat riwayat konsultasi.
                </p>
            </div>
            <div class="shrink-0 rounded-2xl bg-tani-light px-4 py-3 text-left sm:text-right">
                <p class="text-xs font-medium text-tani-muted">Status Penyuluh</p>
                <p class="mt-0.5 font-heading text-base font-bold text-tani-dark">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card
            label="Petani Aktif Terdaftar"
            :value="$activePetaniCount"
            description="Jumlah akun petani aktif di sistem"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Penyuluh Aktif"
            :value="$activePenyuluhCount"
            description="Total penyuluh yang tersedia"
            tone="info"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Wilayah Tugas"
            :value="$user->address ?: 'Belum diisi'"
            description="{{ $user->email }}"
            tone="accent"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </section>

    <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs lg:col-span-7">
            <h3 class="font-heading text-lg font-bold text-tani-ink">Antrean Konsultasi Petani</h3>
            <p class="mt-1 text-sm text-slate-600">Daftar pertanyaan dan laporan foto gejala tanaman dari petani.</p>

            <div class="mt-5">
                <x-empty-state
                    badge="Disiapkan pada Tahap 7"
                    title="Belum ada konsultasi masuk"
                    description="Modul konsultasi dan diagnosis foto akan diaktifkan pada Tahap 7 sehingga penyuluh dapat menjawab pertanyaan dan mengelola status konsultasi."
                />
            </div>
        </div>

        <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs lg:col-span-5">
            <h3 class="font-heading text-lg font-bold text-tani-ink">Petani Terdaftar Terbaru</h3>
            <p class="mt-1 text-sm text-slate-600">Data riil akun petani aktif dari database.</p>

            @if ($recentPetani->isEmpty())
                <div class="mt-5">
                    <x-empty-state
                        title="Belum ada petani terdaftar"
                        description="Petani yang mendaftar akan otomatis tampil di daftar ini."
                    />
                </div>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($recentPetani as $petani)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-tani-ink">{{ $petani->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $petani->address ?: 'Wilayah belum diisi' }}</p>
                            </div>
                            <span class="shrink-0 text-xs text-tani-muted">
                                {{ $petani->created_at?->format('d M Y') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-app-layout>
