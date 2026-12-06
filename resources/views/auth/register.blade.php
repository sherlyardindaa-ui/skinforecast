<x-auth-layout title="Daftar · SkinForecast">
    <h1 class="text-[30px] font-semibold leading-tight text-ink">Buat akun SkinForecast</h1>
    <p class="mt-2 text-sm text-muted">Mulai perjalanan memahami kulitmu.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Rani Putri" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="rani@email.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="birth_date" value="Tanggal lahir · minimal 18 tahun" />
            <x-text-input id="birth_date" type="date" name="birth_date" :value="old('birth_date')" :max="now()->subYears(18)->toDateString()" required />
            <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="privacy_consent" class="flex items-center gap-3">
                <input id="privacy_consent" type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent'))
                       class="h-5 w-5 rounded-[5px] border-line text-maroon-500 focus:ring-maroon-500">
                <span class="text-xs text-muted">Saya menyetujui penggunaan data (privasi).</span>
            </label>
            <x-input-error :messages="$errors->get('privacy_consent')" class="mt-2" />
            <p class="mt-3 text-[11px] text-muted">Pendaftaran hanya tersedia untuk pengguna usia 18 tahun ke atas.</p>
        </div>

        <x-primary-button class="w-full">Daftar</x-primary-button>

        <div class="flex items-center gap-3 text-[11px] text-muted">
            <span class="h-px flex-1 bg-line"></span>atau<span class="h-px flex-1 bg-line"></span>
        </div>

        <a href="{{ route('google.redirect') }}"
           class="inline-flex h-[50px] w-full items-center justify-center rounded-xl border border-line bg-white text-sm font-semibold text-maroon-500 transition hover:bg-cream-200">
            Daftar dengan Google
        </a>

        <p class="pt-2 text-center">
            <a href="{{ route('login') }}" class="text-[13px] font-medium text-maroon-500">Sudah punya akun? Masuk</a>
        </p>
    </form>
</x-auth-layout>