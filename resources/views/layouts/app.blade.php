@php
    $user = auth()->user();
    $profile = $user->skinProfile;
    $firstName = strtok($user->name, ' ');
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';

    $menu = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => ['dashboard', 'forecast.*'], 'icon' => 'grid'],
        ['label' => 'Profil Kulit', 'route' => 'skin-profile.start', 'active' => ['skin-profile.*'], 'icon' => 'user'],
        ['label' => 'Analisis Foto', 'route' => 'photo.create', 'active' => ['photo.*'], 'icon' => 'camera'],
        ['label' => 'Rekomendasi', 'route' => 'routine.index', 'active' => ['routine.*', 'products.*'], 'icon' => 'star'],
        ['label' => 'Pengecek Bahan', 'route' => 'ingredients.check', 'active' => ['ingredients.*'], 'icon' => 'flask'],
        ['label' => 'Jurnal Kulit', 'route' => 'journal.create', 'active' => ['journal.*'], 'icon' => 'book'],
        ['label' => 'Suhu & Siklus', 'route' => 'temperature.index', 'active' => ['temperature.*', 'cycle.*'], 'icon' => 'thermometer'],
    ];

    $deleteHasErrors = $errors->hasBag('accountDeletion') && $errors->getBag('accountDeletion')->isNotEmpty();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans"
      x-data="{ sidebar: false, menu: false, deleteOpen: {{ $deleteHasErrors ? 'true' : 'false' }} }">

    {{-- Latar gelap saat menu seluler terbuka --}}
    <div x-show="sidebar" x-cloak class="fixed inset-0 z-30 bg-ink/30 lg:hidden" @click="sidebar = false"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 flex w-[248px] flex-col overflow-y-auto border-r border-line bg-white transition-transform lg:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="px-7 pt-8">
            <a href="{{ route('dashboard') }}" class="block text-2xl font-semibold leading-tight text-maroon-500">SkinForecast</a>
            <p class="mt-3 text-[10px] font-medium uppercase tracking-wider text-muted">Perawatan personal</p>
        </div>

        <nav class="mt-9 space-y-[11px] px-4">
            @foreach ($menu as $item)
                @php $active = request()->routeIs($item['active']); @endphp
                <a href="{{ $link($item['route']) }}"
                   class="flex h-[46px] items-center gap-3.5 rounded-xl px-4 text-sm transition {{ $active ? 'bg-blush-200 font-semibold text-maroon-500' : 'text-muted hover:bg-cream-100' }}">
                    <x-nav-icon :name="$item['icon']" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mt-auto px-6 pt-8">
            <div class="rounded-xl bg-cream-100 px-4 py-3">
                <p class="text-sm font-semibold text-ink">{{ $firstName }}</p>
                <p class="mt-1 text-[10px] text-muted">
                    @if ($profile?->skinTypeLabel())
                        Kulit {{ strtolower($profile->skinTypeLabel()) }}@if ($profile->city) &middot; {{ $profile->city }}@endif
                    @else
                        {{ $user->email }}
                    @endif
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="px-8 pb-8 pt-5">
            @csrf
            <button type="submit" class="flex items-center gap-3 text-sm text-muted transition hover:text-maroon-500">
                <x-nav-icon name="logout" />
                Keluar
            </button>
        </form>
    </aside>

    {{-- Konten --}}
    <div class="lg:pl-[248px]">
        <div class="mx-auto flex min-h-screen max-w-[1192px] flex-col px-5 sm:px-8 lg:px-10">
            <div class="flex h-[76px] items-center justify-between border-b border-line">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg border border-line bg-white p-2 text-maroon-500 lg:hidden"
                            @click="sidebar = true" aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-muted">
                        Ruang personal @isset($header) / {{ $header }} @endisset
                    </p>
                </div>

                {{-- Menu akun --}}
                <div class="relative" @click.outside="menu = false">
                    <button type="button" @click="menu = !menu"
                            class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-ink transition hover:bg-white"
                            aria-haspopup="true" :aria-expanded="menu">
                        Halo, {{ $firstName }}
                        <svg class="h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" /></svg>
                    </button>

                    <div x-show="menu" x-cloak x-transition
                         class="absolute right-0 z-20 mt-2 w-56 rounded-2xl border border-line bg-white p-2 shadow-lg">
                        <p class="truncate px-3 pb-2 pt-1 text-[11px] text-muted">{{ $user->email }}</p>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-ink transition hover:bg-cream-100">
                                <x-nav-icon name="logout" />
                                Keluar
                            </button>
                        </form>

                        <button type="button" @click="menu = false; deleteOpen = true"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-rose-700 transition hover:bg-cream-100">
                            <x-nav-icon name="trash" />
                            Hapus akun
                        </button>
                    </div>
                </div>
            </div>

            <main class="flex-1 py-[30px]">
                {{ $slot }}
            </main>

            <footer class="py-6 text-[11px] text-muted">
                SkinForecast &middot; Informasi edukatif, bukan diagnosis medis.
            </footer>
        </div>
    </div>

    {{-- Konfirmasi hapus akun --}}
    <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-5"
         role="dialog" aria-modal="true" @keydown.escape.window="deleteOpen = false">
        <div class="absolute inset-0 bg-ink/40" @click="deleteOpen = false"></div>

        <div class="relative w-full max-w-md rounded-[20px] border border-line bg-white p-7 shadow-xl">
            <h2 class="text-xl font-semibold text-ink">Hapus akun?</h2>
            <p class="mt-3 text-sm leading-relaxed text-muted">
                Semua data kulitmu (profil, analisis, jurnal, catatan suhu, dan siklus) akan dihapus permanen dan tidak bisa dikembalikan.
            </p>

            <form method="POST" action="{{ route('account.destroy') }}" class="mt-6 space-y-4">
                @csrf
                @method('DELETE')

                @if ($user->password)
                    <div>
                        <x-input-label for="delete_password" value="Masukkan kata sandimu untuk konfirmasi" />
                        <x-text-input id="delete_password" type="password" name="password" autocomplete="current-password" required />
                        <x-input-error :messages="$errors->getBag('accountDeletion')->get('password')" class="mt-2" />
                    </div>
                @else
                    <div>
                        <x-input-label for="delete_confirmation" value="Ketik HAPUS untuk konfirmasi" />
                        <x-text-input id="delete_confirmation" type="text" name="confirmation" autocomplete="off" required />
                        <x-input-error :messages="$errors->getBag('accountDeletion')->get('confirmation')" class="mt-2" />
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-2">
                    <x-secondary-button type="button" x-on:click="deleteOpen = false" class="px-6">Batal</x-secondary-button>
                    <button type="submit"
                            class="inline-flex h-[50px] items-center justify-center rounded-xl bg-rose-700 px-6 text-sm font-semibold text-white transition hover:bg-rose-800">
                        Hapus akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>