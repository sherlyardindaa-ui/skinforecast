<x-auth-layout title="Masuk · SkinForecast">
    <h1 class="text-[30px] font-semibold leading-tight text-ink">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-muted">Masuk untuk melanjutkan perawatan kulitmu.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="rani@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="mt-2 w-full">Masuk</x-primary-button>

        <div class="flex items-center gap-3 text-[11px] text-muted">
            <span class="h-px flex-1 bg-line"></span>atau<span class="h-px flex-1 bg-line"></span>
        </div>

        <a href="{{ route('google.redirect') }}"
           class="inline-flex h-[50px] w-full items-center justify-center rounded-xl border border-line bg-white text-sm font-semibold text-maroon-500 transition hover:bg-cream-200">
            Masuk dengan Google
        </a>

        <p class="pt-2 text-center">
            <a href="{{ route('register') }}" class="text-[13px] font-medium text-maroon-500">Belum punya akun? Daftar</a>
        </p>
    </form>

    <div class="mt-8 rounded-2xl bg-cream-200 p-6">
        <p class="text-sm font-medium text-ink">Satu halaman masuk, sesuai peranmu.</p>
        <p class="mt-2 text-[11px] text-muted">Pengguna baru melengkapi profil sebelum ke dashboard.</p>
        <div class="mt-3 flex flex-wrap gap-x-10 gap-y-2 text-[13px] font-medium text-maroon-500">
            <a href="{{ route('register') }}">Pengguna baru &rarr;</a>
            <span>Akses administrator &rarr;</span>
        </div>
    </div>
</x-auth-layout>