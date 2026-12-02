<x-guest-layout title="Daftar Akun Petani">
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-tani-ink">Daftar Akun Petani</h1>
        <p class="mt-1 text-sm text-tani-muted">
            Buat akun untuk mengelola lahan, jadwal tanam, dan konsultasi pertanian.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-tani-ink">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Contoh: Budi Santoso"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
            @error('name')
                <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-tani-ink">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="nama@contoh.com"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="phone" class="mb-1.5 block text-sm font-medium text-tani-ink">
                    No. HP <span class="text-xs font-normal text-tani-muted">(Opsional)</span>
                </label>
                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
                >
                @error('phone')
                    <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="mb-1.5 block text-sm font-medium text-tani-ink">
                    Desa / Wilayah <span class="text-xs font-normal text-tani-muted">(Opsional)</span>
                </label>
                <input
                    id="address"
                    name="address"
                    type="text"
                    value="{{ old('address') }}"
                    autocomplete="street-address"
                    placeholder="Desa / Kecamatan"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
                >
                @error('address')
                    <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-tani-ink">Kata Sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-tani-ink">Konfirmasi Kata Sandi</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
        </div>

        <button
            type="submit"
            class="mt-2 flex w-full cursor-pointer items-center justify-center rounded-xl bg-tani-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-tani-dark focus:ring-2 focus:ring-tani-primary/30 focus:outline-none"
        >
            Daftar Akun Petani
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center text-sm text-tani-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-tani-primary hover:text-tani-dark hover:underline">
            Masuk di sini
        </a>
    </div>
</x-guest-layout>
