<x-app-layout
    title="Dashboard Administrator"
    subtitle="Ringkasan data pengguna sistem dan kesiapan master data pertanian."
>
    <section class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <x-badge variant="dark">Administrator</x-badge>
                <h2 class="mt-3 font-heading text-2xl font-bold text-tani-ink">
                    Selamat datang, {{ $user->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Statistik di bawah dihitung langsung dari data nyata pada database TaniCerdas.
                </p>
            </div>
            <div class="shrink-0 rounded-2xl bg-tani-light px-4 py-3 text-left sm:text-right">
                <p class="text-xs font-medium text-tani-muted">Akun Aktif</p>
                <p class="mt-0.5 font-heading text-base font-bold text-tani-dark">
                    {{ $activeUsersCount }} / {{ $totalUsers }} pengguna
                </p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card
            label="Total Pengguna"
            :value="$totalUsers"
            description="Seluruh akun terdaftar di database"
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
            label="Petani"
            :value="$petaniCount"
            description="Akun dengan peran petani"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22v-9" />
                    <path d="M12 13C12 8.5 8.5 5 4 5c0 4.5 3.5 8 8 8Z" />
                    <path d="M12 13c0-4.5 3.5-8 8-8 0 4.5-3.5 8-8 8Z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Penyuluh Pertanian"
            :value="$penyuluhCount"
            description="Akun pendamping konsultasi"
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
            label="Status Pengguna Aktif"
            :value="$activeUsersCount"
            description="Akun yang dapat mengakses sistem"
            tone="accent"
        >
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </section>

    <section class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-heading text-lg font-bold text-tani-ink">Pengguna Terbaru di Sistem</h3>
                <p class="text-sm text-slate-600">Menampilkan hingga 8 akun terbaru langsung dari tabel pengguna.</p>
            </div>
            <x-badge variant="neutral">Data Database Nyata</x-badge>
        </div>

        @if ($recentUsers->isEmpty())
            <div class="mt-5">
                <x-empty-state
                    title="Belum ada pengguna terdaftar"
                    description="Data pengguna akan muncul di tabel ini setelah ada akun yang dibuat."
                />
            </div>
        @else
            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-tani-bg text-xs font-semibold tracking-wider text-tani-muted uppercase">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Email</th>
                            <th scope="col" class="px-4 py-3">Peran</th>
                            <th scope="col" class="px-4 py-3">Wilayah</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($recentUsers as $item)
                            <tr class="hover:bg-tani-bg/60">
                                <td class="px-4 py-3 font-semibold text-tani-ink whitespace-nowrap">{{ $item->name }}</td>
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $item->email }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @php
                                        $roleBadge = match ($item->role->value) {
                                            'admin' => 'dark',
                                            'penyuluh' => 'info',
                                            default => 'green',
                                        };
                                    @endphp
                                    <x-badge :variant="$roleBadge">{{ $item->role->label() }}</x-badge>
                                </td>
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $item->address ?: '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$item->is_active ? 'green' : 'danger'">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $item->created_at?->format('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="rounded-2xl border border-emerald-900/10 bg-white p-6 shadow-2xs">
        <h3 class="font-heading text-lg font-bold text-tani-ink">Master Data Tanaman</h3>
        <p class="mt-1 text-sm text-slate-600">
            Pengelolaan kategori, varietas, kebutuhan tanah, fase pertumbuhan, pemupukan, perawatan, dan penyakit tanaman.
        </p>

        <div class="mt-5">
            <x-empty-state
                badge="Disiapkan pada Tahap 4"
                title="Master data 6 komoditas wajib siap dibangun di Tahap 4"
                description="Struktur database ternormalisasi untuk Padi, Jagung, Jeruk, Cabai, Terong Belanda, Kopi, serta halaman CRUD Admin akan dibuat pada tahap berikutnya."
            />
        </div>
    </section>
</x-app-layout>
