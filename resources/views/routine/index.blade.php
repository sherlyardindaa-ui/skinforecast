<x-app-layout>
    <x-slot name="header">Rekomendasi</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Rutinitas sederhana, sesuai kulitmu.</h1>
    <p class="mt-2 text-sm text-muted">
        Disesuaikan untuk kulit {{ mb_strtolower($profile->skinTypeLabel()) }},
        concern {{ mb_strtolower($profile->concernLabels()[0] ?? '-') }},
        dan cuaca {{ $profile->city }}.
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-6 rounded-2xl bg-blush-200 px-6 py-5">
        <div class="flex flex-wrap gap-x-24 gap-y-4">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-maroon-500">Profilmu</p>
                <p class="mt-2 text-base font-semibold text-ink">{{ $profile->skinTypeLabel() }} &middot; {{ $profile->concernLabels()[0] ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-maroon-500">Anggaran per bulan</p>
                <p class="mt-2 text-base font-semibold text-ink">Rp {{ number_format($profile->monthly_budget, 0, ',', '.') }}</p>
            </div>
        </div>
        <a href="{{ route('skin-profile.start') }}" class="text-xs font-medium text-maroon-500">Ubah &rarr;</a>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-2">
        @foreach ($routines as $routine)
            <section class="rounded-[20px] border border-line bg-white p-[26px]">
                <h2 class="text-2xl font-semibold text-ink">{{ $routine['title'] }}</h2>
                <p class="mt-3 text-xs text-muted">{{ $routine['subtitle'] }}</p>

                <ol class="mt-8 space-y-9">
                    @forelse ($routine['steps'] as $i => $step)
                        <li class="flex gap-[18px]">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blush-200 text-[13px] font-semibold text-maroon-500">{{ $i + 1 }}</span>
                            <div>
                                <p class="text-base font-semibold text-ink">{{ $step->name }}</p>
                                <p class="mt-1.5 text-xs text-muted">{{ config("routine.steps.{$step->slug}.{$routine['key']}", config('routine.fallback')) }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-muted">Belum ada langkah untuk rutinitas ini.</li>
                    @endforelse
                </ol>
            </section>
        @endforeach
    </div>

    <div class="mt-7 rounded-[14px] bg-cream-200 px-6 py-5 text-[13px] text-muted">
        Informasi edukatif, bukan jaminan cocok untuk semua orang. Perhatikan respons kulitmu.
    </div>

    <div class="mt-8 flex justify-end">
        <a href="{{ route('products.index') }}"
           class="inline-flex h-12 items-center rounded-xl bg-maroon-500 px-[81px] text-[13px] font-semibold text-white transition hover:bg-maroon-600">
            Lihat Produk Sesuai Anggaran &rarr;
        </a>
    </div>
</x-app-layout>