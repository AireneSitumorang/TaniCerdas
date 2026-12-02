<x-guest-layout title="Masuk">
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-bold text-tani-ink">Masuk ke TaniCerdas</h1>
        <p class="mt-1 text-sm text-tani-muted">
            Silakan masuk menggunakan akun petani, penyuluh, atau administrator Anda.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-tani-light px-4 py-3 text-sm text-tani-dark">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-tani-ink">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@contoh.com"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-tani-ink">Kata Sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-tani-ink placeholder:text-slate-400 focus:border-tani-primary focus:ring-2 focus:ring-tani-primary/20 focus:outline-none"
            >
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-tani-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-sm text-tani-muted">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    class="h-4 w-4 rounded border-slate-300 text-tani-primary focus:ring-tani-primary"
                >
                <span>Ingat saya</span>
            </label>
        </div>

        <button
            type="submit"
            class="mt-2 flex w-full cursor-pointer items-center justify-center rounded-xl bg-tani-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-tani-dark focus:ring-2 focus:ring-tani-primary/30 focus:outline-none"
        >
            Masuk
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center text-sm text-tani-muted">
        Belum punya akun petani?
        <a href="{{ route('register') }}" class="font-semibold text-tani-primary hover:text-tani-dark hover:underline">
            Daftar sekarang
        </a>
    </div>
</x-guest-layout>
