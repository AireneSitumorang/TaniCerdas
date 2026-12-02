<x-app-layout
    title="Dashboard Petani"
    subtitle="Ringkasan akun dan kesiapan pengelolaan lahan serta tanaman Anda."
>
    <section class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <x-badge variant="green">Petani</x-badge>
                <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink">
                    Selamat datang, {{ $user->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Akun Anda aktif dan siap digunakan. Modul lahan, jadwal tanam, diagnosis foto, dan konsultasi akan terhubung ke halaman ini secara bertahap.
                </p>
            </div>
            <div class="shrink-0 rounded-2xl bg-tani-light px-4 py-3 text-left sm:text-right">
                <p class="text-xs font-medium text-tani-muted">Status Akun</p>
                <p class="mt-0.5 font-heading text-base font-bold text-tani-dark">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card
            label="Peran Pengguna"
            :value="$user->role->label()"
            description="Hak akses aktif saat ini"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Desa / Wilayah"
            :value="$user->address ?: 'Belum diisi'"
            description="Lokasi lahan atau domisili"
            tone="accent"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="No. Telepon"
            :value="$user->phone ?: 'Belum diisi'"
            description="Kontak terdaftar pada akun"
            tone="info"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Terdaftar Sejak"
            :value="$user->created_at?->format('d M Y') ?? '-'"
            description="{{ $user->email }}"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                    <line x1="16" x2="16" y1="2" y2="6" />
                    <line x1="8" x2="8" y1="2" y2="6" />
                    <line x1="3" x2="21" y1="10" y2="10" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </section>

    <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs">
            <h3 class="font-heading text-lg font-bold text-tani-ink">Lahan &amp; Siklus Tanam</h3>
            <p class="mt-1 text-sm text-slate-600">Pantau kondisi lahan, jenis komoditas, serta umur dan fase pertumbuhan.</p>

            <div class="mt-5">
                <x-empty-state
                    badge="Disiapkan pada Tahap 4 & 5"
                    title="Belum ada data lahan dan tanaman"
                    description="Setelah Master Data Tanaman dan Pengelolaan Lahan selesai dibangun, Anda dapat mencatat lahan dan memantau fase tumbuh tanaman di sini."
                />
            </div>
        </div>

        <div class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs">
            <h3 class="font-heading text-lg font-bold text-tani-ink">Kalender &amp; Konsultasi</h3>
            <p class="mt-1 text-sm text-slate-600">Jadwal pemupukan, pengingat perawatan, diagnosis foto, dan tanya jawab penyuluh.</p>

            <div class="mt-5">
                <x-empty-state
                    badge="Disiapkan pada Tahap 6 & 7"
                    title="Belum ada jadwal maupun konsultasi aktif"
                    description="Pengingat pemupukan, kalender aktivitas pertanian, serta konsultasi dengan penyuluh akan tampil di panel ini."
                />
            </div>
        </div>
    </section>
</x-app-layout>
