<x-app-layout>
    <x-slot name="header">Rekomendasi</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Detail produk</h1>
    <p class="mt-2 text-sm text-muted">Informasi produk rujukan untuk tiga langkah rutinitasmu.</p>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            <div class="flex flex-col rounded-[18px] border border-line bg-white p-4">
                @if ($url = $item->imageUrl())
                    <img src="{{ $url }}" alt="{{ $item->name }}" class="h-[213px] w-full rounded-xl object-cover">
                @else
                    <div class="h-[213px] w-full rounded-xl bg-blush-200"></div>
                @endif

                <div class="flex flex-1 flex-col px-[6px] pb-2 pt-5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-maroon-500">{{ $item->category->name }}</p>
                    <h2 class="mt-3 text-[23px] font-semibold leading-tight text-ink">{{ $item->name }}</h2>
                    <p class="mt-2 text-[13px] text-muted">{{ $item->brand }}</p>
                    <p class="mt-4 text-[21px] font-semibold text-maroon-500">{{ $item->formattedPrice() }}</p>
                    <p class="mt-5 text-[13px] leading-relaxed text-muted">{{ $item->description }}</p>

                    <div class="mt-auto pt-6">
                        <p class="text-[11px] font-medium text-ink">{{ $item->category->timeLabel() }} &middot; langkah {{ $item->category->step_order }}</p>
                        <p class="mt-2 text-[10px] text-muted">Nomor BPOM: {{ $item->bpom_number ?: 'belum dicantumkan' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <p class="mt-6 text-xs text-muted">Periksa label dan nomor BPOM sebelum penggunaan. Informasi edukatif, bukan jaminan kecocokan.</p>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('products.index') }}"
           class="inline-flex h-12 items-center rounded-xl border border-line bg-white px-[57px] text-[13px] font-semibold text-maroon-500 transition hover:bg-cream-200">
            &larr; Daftar Produk
        </a>
        <a href="{{ route('routine.index') }}"
           class="inline-flex h-12 items-center rounded-xl bg-maroon-500 px-[78px] text-[13px] font-semibold text-white transition hover:bg-maroon-600">
            Kembali ke Rutinitas &rarr;
        </a>
    </div>
</x-app-layout>