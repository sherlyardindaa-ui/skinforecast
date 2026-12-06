@php
    $home = auth()->check() ? auth()->user()->homeRoute() : null;
    $features = [
        ['title' => 'Prakiraan harian', 'text' => 'Saran perawatan sesuai profil kulit dan cuaca.'],
        ['title' => 'Analisis foto', 'text' => 'Kenali tipe kulit dan masalah umum kulitmu.'],
        ['title' => 'Rekomendasi', 'text' => 'Rutinitas dan produk sesuai anggaranmu.'],
    ];
    $steps = ['Lengkapi profil kulitmu', 'Kenali prakiraan hari ini', 'Catat dan pahami perubahan'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} · Kenali Kulitmu, Sesuaikan Perawatanmu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="mx-auto flex min-h-screen max-w-[1440px] flex-col px-5 sm:px-8 lg:px-16">

        {{-- Header --}}
        <header x-data="{ open: false }">
            <div class="flex items-start justify-between pt-8 lg:pt-[35px]">
                <x-brand />

                <nav class="hidden h-[50px] items-center gap-14 md:flex">
                    <a href="{{ route('home') }}" class="text-[13px] font-medium text-maroon-500">Beranda</a>
                    <a href="#fitur" class="text-[13px] font-medium text-maroon-500">Fitur</a>
                    <a href="#cara-kerja" class="text-[13px] font-medium text-maroon-500">Cara Kerja</a>

                    @if ($home)
                        <a href="{{ $home }}" class="inline-flex h-[50px] items-center rounded-xl bg-maroon-500 px-8 text-sm font-semibold text-white transition hover:bg-maroon-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[13px] font-medium text-maroon-500">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex h-[50px] items-center rounded-xl bg-maroon-500 px-[41px] text-sm font-semibold text-white transition hover:bg-maroon-600">Daftar</a>
                    @endif
                </nav>

                <button type="button" class="rounded-xl border border-line bg-white p-3 text-maroon-500 md:hidden"
                        @click="open = !open" aria-label="Buka menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <nav x-show="open" x-cloak class="mt-4 flex flex-col gap-3 rounded-2xl border border-line bg-white p-4 md:hidden">
                <a href="{{ route('home') }}" class="text-sm font-medium text-maroon-500">Beranda</a>
                <a href="#fitur" @click="open = false" class="text-sm font-medium text-maroon-500">Fitur</a>
                <a href="#cara-kerja" @click="open = false" class="text-sm font-medium text-maroon-500">Cara Kerja</a>
                @if ($home)
                    <a href="{{ $home }}" class="text-sm font-semibold text-maroon-500">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-maroon-500">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-maroon-500">Daftar</a>
                @endif
            </nav>
        </header>

        @if (session('status'))
            <div class="mt-6 rounded-xl bg-blush-200 px-4 py-3 text-sm text-maroon-600">{{ session('status') }}</div>
        @endif

        <main class="flex-1">
            {{-- Hero --}}
            <section class="grid items-start gap-12 pt-14 lg:grid-cols-[minmax(0,1fr)_535px] lg:pt-20">
                <div>
                    <span class="inline-flex h-[30px] items-center rounded-full bg-blush-200 px-4 text-[10px] font-semibold uppercase tracking-wider text-maroon-500">
                        Personal Skin Forecast
                    </span>

                    <h1 class="mt-8 text-4xl font-semibold leading-[1.15] text-ink sm:text-5xl lg:text-[50px]">
                        Kenali Kulitmu,<br>Sesuaikan Perawatanmu
                    </h1>

                    <p class="mt-6 max-w-[650px] text-[17px] leading-[26px] text-muted">
                        Pahami kebutuhan kulit dari cuaca, rutinitas, dan catatan harianmu. Mulai perawatan yang lebih personal.
                    </p>

                    <div class="mt-12 flex flex-wrap gap-4">
                        <a href="{{ $home ?? route('register') }}"
                           class="inline-flex h-[50px] items-center rounded-xl bg-maroon-500 px-[53px] text-sm font-semibold text-white transition hover:bg-maroon-600">
                            Mulai Kenali Kulitmu &rarr;
                        </a>
                        <a href="#fitur"
                           class="inline-flex h-[50px] items-center rounded-xl border border-line bg-white px-[46px] text-sm font-semibold text-maroon-500 transition hover:bg-cream-200">
                            Jelajahi Fitur
                        </a>
                    </div>

                    <p class="mt-6 text-xs text-muted">Untuk usia 18+ &middot; Data kulitmu tetap personal</p>
                </div>

                {{-- Contoh tampilan dashboard (data contoh dari Figma) --}}
                <div class="rounded-[28px] bg-blush-200 p-8">
                    <div class="rounded-[18px] bg-white p-7">
                        <h2 class="text-[23px] font-semibold text-ink">Halo, Rani</h2>
                        <p class="mt-1 text-xs text-muted">Kulitmu dan cuaca hari ini</p>

                        <div class="mt-5 flex items-center justify-between gap-4 rounded-2xl bg-cream-100 px-5 py-5">
                            <div>
                                <p class="text-[10px] font-medium uppercase tracking-wide text-muted">Jakarta &middot; Cerah berawan</p>
                                <p class="mt-2 text-[43px] font-semibold leading-none text-ink">31&deg;</p>
                            </div>
                            <p class="text-[11px] text-muted">Lembap 78% &middot; UV 8</p>
                        </div>

                        <p class="mt-5 text-[17px] font-medium text-ink">Kulit butuh perlindungan ekstra.</p>
                        <p class="mt-1 text-xs text-muted">Gunakan sunscreen dan pelembap ringan.</p>

                        <a href="{{ $home ?? route('login') }}"
                           class="mt-6 inline-flex h-[50px] items-center rounded-xl bg-maroon-500 px-[63px] text-sm font-semibold text-white transition hover:bg-maroon-600">
                            Lihat prakiraan kulit
                        </a>
                    </div>
                </div>
            </section>

            {{-- Fitur --}}
            <section id="fitur" class="mt-20 scroll-mt-8">
                <h2 class="text-[27px] font-semibold text-ink">Lebih mengenal. Lebih sesuai.</h2>

                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($features as $i => $feature)
                        <div class="rounded-[18px] border border-line bg-white p-[22px]">
                            <p class="text-xs font-semibold text-maroon-500">{{ sprintf('%02d', $i + 1) }}</p>
                            <h3 class="mt-3 text-[19px] font-semibold text-ink">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-xs text-muted">{{ $feature['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Cara kerja --}}
            <section id="cara-kerja" class="mt-20 scroll-mt-8 pb-10">
                <div class="rounded-[28px] bg-blush-200 p-8 lg:p-10">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Cara kerja</p>
                    <h2 class="mt-3 text-[27px] font-semibold text-ink">Mulai dalam tiga langkah.</h2>

                    <ol class="mt-8 grid gap-6 md:grid-cols-3">
                        @foreach ($steps as $i => $step)
                            <li class="flex items-center gap-[17px]">
                                <span class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[14px] bg-white text-xs font-semibold text-maroon-500">
                                    {{ sprintf('%02d', $i + 1) }}
                                </span>
                                <span class="text-base font-medium text-ink">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        </main>

        <x-footer-note />
    </div>
</body>
</html>