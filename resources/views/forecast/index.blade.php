@php
    $link = fn (string $name) => Route::has($name) ? route($name) : '#';
@endphp

<x-app-layout>
    <x-slot name="header">Prakiraan Kulit</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Prakiraan kulit beberapa hari ke depan</h1>
    <p class="mt-2 text-sm text-muted">Sesuaikan perawatan dengan cuaca {{ $profile->city }} dan profil kulitmu.</p>

    <div class="mt-8">
        <x-forecast-tabs active="days" />
    </div>

    @if ($days->isNotEmpty())
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($days as $i => $day)
                @php $date = \Illuminate\Support\Carbon::parse($day['date']); @endphp
                <div class="rounded-[18px] border border-line p-[22px] {{ $i === 0 ? 'bg-blush-200' : 'bg-white' }}">
                    <p class="text-lg font-semibold text-ink">{{ $date->translatedFormat('l') }}</p>
                    <p class="mt-1 text-xs text-muted">{{ $date->translatedFormat('j M') }}</p>

                    <div class="mt-7 flex items-center gap-4">
                        <x-weather-icon :name="$day['icon']" class="h-9 w-9 shrink-0" />
                        <p class="text-[37px] font-semibold leading-none text-ink">{{ $day['temp_max'] }}&deg;</p>
                    </div>
                    <p class="mt-1 text-xs text-muted">{{ $day['condition'] }}</p>

                    <p class="mt-6 text-xs text-muted">Kelembapan&nbsp; {{ $day['humidity'] ?? '-' }}%</p>
                    <p class="mt-3 text-xs text-muted">Indeks UV&nbsp; {{ $day['uv'] ?? '-' }} &middot; {{ \App\Services\WeatherService::uvLabel($day['uv']) }}</p>

                    <div class="mt-6 border-t border-line pt-5">
                        <p class="text-sm font-semibold text-ink">{{ $day['forecast']['label'] }}</p>
                        <p class="mt-3 text-xs text-muted">{{ $day['forecast']['tip'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mt-8 rounded-[20px] border border-line bg-white p-[26px] text-sm text-muted">
            Data cuaca belum dapat dimuat. Coba muat ulang halaman beberapa saat lagi.
        </div>
    @endif

    <div class="mt-8 flex flex-col gap-6 rounded-[20px] bg-cream-200 p-7 md:flex-row md:items-end md:justify-between">
        <div>
            <h2 class="text-[23px] font-semibold text-ink">Cuaca berubah, rutinitas tetap sederhana.</h2>
            <p class="mt-4 max-w-xl text-sm leading-relaxed text-muted">
                Prakiraan membantu menyesuaikan perawatan, bukan memastikan kondisi kulit.
                Perhatikan respons kulitmu dan hindari mencoba banyak bahan aktif sekaligus.
            </p>
        </div>
        <a href="{{ $link('routine.index') }}"
           class="inline-flex h-12 shrink-0 items-center justify-center rounded-xl bg-maroon-500 px-[71px] text-[13px] font-semibold text-white transition hover:bg-maroon-600">
            Lihat rekomendasi &rarr;
        </a>
    </div>
</x-app-layout>