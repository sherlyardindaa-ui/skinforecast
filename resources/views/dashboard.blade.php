@php
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';
    $labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $shortcuts = [
        ['Analisis Foto', 'Kenali kondisi umum kulitmu.', 'photo.create'],
        ['Rekomendasi', 'Lihat rutinitas yang sesuai.', 'routine.index'],
        ['Cek Bahan', 'Pahami kombinasi bahan aktif.', 'ingredients.check'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">Prakiraan Kulit</x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-xl bg-blush-200 px-4 py-3 text-sm text-maroon-600">{{ session('status') }}</div>
    @endif

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Hari yang baik untuk mengenal kulitmu.</h1>
    <p class="mt-2 text-sm text-muted">
        {{ now()->translatedFormat('l, j F Y') }} &middot;
        Profil kulit {{ mb_strtolower($profile->skinTypeLabel()) }} &middot;
        Concern {{ mb_strtolower($profile->concernLabels()[0] ?? '-') }}
    </p>

    {{-- Cuaca dan ringkasan jurnal --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-[523fr_565fr]">
        <div class="rounded-[20px] bg-blush-200 p-6">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Cuaca &middot; {{ $profile->city }}</p>

            @if ($weather)
                <div class="mt-5 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[55px] font-semibold leading-none text-ink">{{ $weather['current']['temperature'] }}&deg;C</p>
                        <p class="mt-3 text-base text-muted">{{ $weather['current']['condition'] }}</p>
                    </div>
                    <x-weather-icon :name="$weather['current']['icon']" class="h-16 w-16" />
                </div>

                <div class="mt-5 flex flex-wrap justify-between gap-2 border-t border-dusty-300 pt-3 text-xs text-ink">
                    <span>Kelembapan {{ $weather['current']['humidity'] ?? '-' }}%</span>
                    <span>Indeks UV {{ $today['uv'] ?? '-' }} &middot; {{ \App\Services\WeatherService::uvLabel($today['uv'] ?? null) }}</span>
                </div>
            @else
                <p class="mt-6 text-sm text-ink">Data cuaca belum dapat dimuat. Coba muat ulang halaman beberapa saat lagi.</p>
            @endif
        </div>

        <div class="rounded-[20px] border border-line bg-white p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold text-ink">Ringkasan jurnal</h2>
                <a href="{{ $link('journal.chart') }}" class="text-xs font-medium text-maroon-500">Lihat grafik &rarr;</a>
            </div>

            <svg viewBox="0 0 490 96" class="mt-5 w-full overflow-visible" role="img" aria-label="Grafik skor minyak minggu ini">
                @foreach ([0, 24, 48, 72, 96] as $y)
                    <line x1="0" x2="490" y1="{{ $y }}" y2="{{ $y }}" class="stroke-line" />
                @endforeach

                @if (count($chart['points']) > 1)
                    <polyline points="{{ $chart['polyline'] }}" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="stroke-maroon-500" />
                @endif

                @foreach ($chart['points'] as $point)
                    <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" class="fill-maroon-500" />
                @endforeach
            </svg>

            <div class="mt-3 grid grid-cols-7 text-center text-[10px] text-muted">
                @foreach ($labels as $label)
                    <span>{{ $label }}</span>
                @endforeach
            </div>

            @if (empty($chart['points']))
                <p class="mt-4 text-xs text-muted">
                    Belum ada catatan jurnal minggu ini.
                    <a href="{{ $link('journal.create') }}" class="font-medium text-maroon-500">Catat hari ini &rarr;</a>
                </p>
            @endif
        </div>
    </div>

    {{-- Tab dan prakiraan kulit hari ini --}}
    <div class="mt-8">
        <x-forecast-tabs active="today" />
    </div>

    @if ($skinForecast)
        <div class="mt-6 rounded-[20px] border border-line bg-white p-[26px]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Prakiraan kulit hari ini</p>
            <h2 class="mt-4 text-[22px] font-semibold leading-tight text-ink sm:text-[25px]">{{ $skinForecast['headline'] }}</h2>
            <p class="mt-3 text-sm text-muted">{{ $skinForecast['explanation'] }}</p>

            <div class="mt-5 rounded-lg bg-cream-200 px-4 py-2 text-xs leading-relaxed text-ink">
                Saran: {{ $skinForecast['advice'] }}
                @if ($skinForecast['profile_note'])
                    {{ $skinForecast['profile_note'] }}
                @endif
            </div>
        </div>
    @else
        <div class="mt-6 rounded-[20px] border border-line bg-white p-[26px] text-sm text-muted">
            Prakiraan kulit belum tersedia karena data cuaca belum dapat dimuat.
        </div>
    @endif

    {{-- Pintasan fitur --}}
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach ($shortcuts as [$title, $text, $route])
            <a href="{{ $link($route) }}" class="relative block rounded-2xl border border-line bg-white p-[22px] transition hover:bg-cream-200">
                <h3 class="text-[19px] font-semibold text-ink">{{ $title }}</h3>
                <p class="mt-3 text-xs text-muted">{{ $text }}</p>
                <span class="absolute right-[22px] top-[22px] text-[21px] text-maroon-500">&rarr;</span>
            </a>
        @endforeach
    </div>
</x-app-layout>