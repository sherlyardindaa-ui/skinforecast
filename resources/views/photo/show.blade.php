<x-app-layout>
    <x-slot name="header">Analisis Foto</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Hasil analisis awal kulitmu</h1>
    <p class="mt-2 text-sm text-muted">Ringkasan ini membantu mengenali kulit, bukan menggantikan pemeriksaan dokter.</p>

    <div class="mt-8 rounded-2xl bg-ok-50 px-6 py-5">
        <p class="text-[17px] font-semibold text-ok-600">&check; Analisis selesai &middot; pencahayaan memadai</p>
        <p class="mt-2 text-xs text-ok-600">
            Foto telah dihapus setelah analisis. Ringkasan hasil tersimpan secara personal.
            &middot; {{ $analysis->analyzed_at->translatedFormat('j F Y, H:i') }}
            @if ($analysis->source === 'claude') &middot; Dibantu AI @endif
        </p>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[537fr_551fr]">
        <div class="rounded-[20px] border border-line bg-white p-7">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Tipe kulit</p>
            <p class="mt-6 text-[34px] font-semibold leading-tight text-ink">{{ $analysis->skin_type_label }}</p>
            <p class="mt-5 text-sm leading-relaxed text-muted">{{ $analysis->skin_type_note }}</p>
        </div>

        <div class="rounded-[20px] border border-line bg-white p-7">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-maroon-500">Masalah umum</p>
            <p class="mt-6 text-[25px] font-semibold leading-tight text-ink">{{ $analysis->concern_title }}</p>
            <p class="mt-5 text-sm leading-relaxed text-muted">{{ $analysis->concern_note }}</p>
        </div>
    </div>

    <div class="mt-7 rounded-[20px] bg-blush-200 p-7">
        <h2 class="text-[22px] font-semibold text-ink">Langkah berikutnya, rawat dengan lembut.</h2>
        <p class="mt-4 max-w-3xl text-sm leading-relaxed text-muted">{{ $analysis->care_note }}</p>
    </div>

    <p class="mt-6 text-xs text-muted">Bukan diagnosis medis. Kondisi kulit dan pencahayaan dapat memengaruhi hasil.</p>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('photo.create') }}"
           class="inline-flex h-12 items-center rounded-xl border border-line bg-white px-[50px] text-[13px] font-semibold text-maroon-500 transition hover:bg-cream-200">
            Hapus foto / unggah ulang
        </a>
        <a href="{{ route('routine.index') }}"
           class="inline-flex h-12 items-center rounded-xl bg-maroon-500 px-[82px] text-[13px] font-semibold text-white transition hover:bg-maroon-600">
            Lihat Rekomendasi &rarr;
        </a>
    </div>
</x-app-layout>