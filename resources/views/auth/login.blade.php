@php
    $adminMode = request('peran') === 'admin';
@endphp

<x-auth-layout :title="$adminMode ? 'Masuk Administrator · SkinForecast' : 'Masuk · SkinForecast'">
    <h1 class="text-[30px] font-semibold leading-tight text-ink">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-muted">
        {{ $adminMode ? 'Masuk dengan akun administrator.' : 'Masuk untuk melanjutkan perawatan kulitmu.' }}
    </p>

    @if ($adminMode)
        <span class="mt-3 inline-flex rounded-full bg-blush-200 px-3 py-1 text-[11px] font-semibold text-maroon-500">Akses administrator</span>
    @endif

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                          :placeholder="$adminMode ? 'admin@skinforecast.test' : 'rani@email.com'"
                          required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="mt-2 w-full">Masuk</x-primary-button>

        @unless ($adminMode)
            <div class="flex items-center gap-3 text-[11px] text-muted">
                <span class="h-px flex-1 bg-line"></span>atau<span class="h-px flex-1 bg-line"></span>
            </div>

            <x-google-button label="Masuk dengan Google" />

            <p class="pt-2 text-center">
                <a href="{{ route('register') }}" class="text-[13px] font-medium text-maroon-500">Belum punya akun? Daftar</a>
            </p>
        @endunless
    </form>

    <div class="mt-8 rounded-2xl bg-cream-200 p-6">
        <p class="text-sm font-medium text-ink">Satu halaman masuk, sesuai peranmu.</p>
        <p class="mt-2 text-[11px] text-muted">Pengguna baru melengkapi profil sebelum ke dashboard.</p>
        <div class="mt-3 flex flex-wrap gap-x-10 gap-y-2 text-[13px] font-medium text-maroon-500">
            <a href="{{ route('register') }}" class="hover:underline">Pengguna baru &rarr;</a>

            @if ($adminMode)
                <a href="{{ route('login') }}" class="hover:underline">Masuk sebagai pengguna &rarr;</a>
            @else
                <a href="{{ route('login', ['peran' => 'admin']) }}" class="hover:underline">Akses administrator &rarr;</a>
            @endif
        </div>
    </div>
</x-auth-layout>