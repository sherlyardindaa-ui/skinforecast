@php
    $words = [1 => 'satu', 2 => 'dua', 3 => 'tiga', 4 => 'empat', 5 => 'lima', 6 => 'enam'];
    $rupiah = fn (int $value) => 'Rp '.number_format($value, 0, ',', '.');
    $sorts = ['termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi', 'nama' => 'Nama A-Z'];
@endphp

<x-app-layout>
    <x-slot name="header">Rekomendasi</x-slot>

    <h1 class="text-[26px] font-semibold leading-tight text-ink sm:text-[31px]">Produk untuk melengkapi rutinitasmu</h1>
    <p class="mt-2 text-sm text-muted">Pilihan produk disesuaikan dengan profil kulit dan anggaran per bulan.</p>

    <form method="GET" action="{{ route('products.index') }}" class="mt-8 flex flex-wrap items-end justify-between gap-5">
        <div class="flex flex-wrap gap-5">
            <div class="w-full sm:w-[302px]">
                <label for="anggaran" class="mb-2 block text-[11px] font-medium text-muted">Anggaran</label>
                <x-select-input id="anggaran" name="anggaran" class="!h-[50px] text-[13px]" onchange="this.form.submit()">
                    @foreach ($budgetOptions as $option)
                        <option value="{{ $option }}" @selected($option === $budget)>{{ $rupiah($option) }}</option>
                    @endforeach
                </x-select-input>
            </div>

            <div class="w-full sm:w-[302px]">
                <label for="urutkan" class="mb-2 block text-[11px] font-medium text-muted">Urutkan</label>
                <x-select-input id="urutkan" name="urutkan" class="!h-[50px] text-[13px]" onchange="this.form.submit()">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </x-select-input>
            </div>
        </div>

        <a href="{{ route('routine.index') }}" class="pb-3 text-xs font-medium text-maroon-500">&larr; Kembali ke rutinitas</a>
    </form>

    @if ($products->isEmpty())
        <div class="mt-8 rounded-[18px] border border-line bg-white p-7 text-sm text-muted">
            Belum ada produk yang sesuai dengan profil kulitmu.
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <div class="flex flex-col rounded-[18px] border border-line bg-white p-4">
                    @if ($url = $product->imageUrl())
                        <img src="{{ $url }}" alt="{{ $product->name }}" class="h-[235px] w-full rounded-[14px] object-cover">
                    @else
                        <div class="h-[235px] w-full rounded-[14px] bg-blush-200"></div>
                    @endif

                    <div class="flex flex-1 flex-col px-[6px] pb-2 pt-5">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-maroon-500">{{ $product->category->name }}</p>
                        <h2 class="mt-3 text-[22px] font-semibold leading-tight text-ink">{{ $product->name }}</h2>
                        <p class="mt-2 text-[13px] text-muted">{{ $product->brand }}</p>
                        <p class="mt-5 text-xl font-semibold text-maroon-500">{{ $product->formattedPrice() }}</p>

                        @if ($product->within_budget)
                            <span class="mt-3 inline-flex w-fit rounded-full bg-ok-50 px-3 py-1 text-[10px] font-semibold text-ok-600">Dalam anggaran</span>
                        @else
                            <span class="mt-3 inline-flex w-fit rounded-full bg-sand-100 px-3 py-1 text-[10px] font-semibold text-sand-700">Di atas anggaran</span>
                        @endif

                        <div class="mt-auto pt-5 text-right">
                            <a href="{{ route('products.show', $product) }}" class="text-xs font-medium text-maroon-500">Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-8 rounded-2xl bg-blush-200 px-6 py-5">
        @if ($stepCount > 0)
            <p class="text-[17px] font-semibold text-ink">Total {{ $words[$stepCount] ?? $stepCount }} langkah: {{ $rupiah($total) }}</p>
            <p class="mt-2 text-[11px] text-muted">
                @if ($total <= $budget)
                    Masih dalam anggaran {{ $rupiah($budget) }}
                @else
                    Melebihi anggaran {{ $rupiah($budget) }} sebesar {{ $rupiah($total - $budget) }}
                @endif
                &middot; Total dihitung dari produk termurah di tiap langkah. Informasi edukatif, bukan jaminan kecocokan.
            </p>
        @else
            <p class="text-[17px] font-semibold text-ink">Belum ada produk untuk menyusun rutinitas.</p>
        @endif

        @if ($missing->isNotEmpty())
            <p class="mt-2 text-[11px] text-muted">Belum ada produk yang cocok untuk: {{ $missing->pluck('name')->implode(', ') }}.</p>
        @endif
    </div>
</x-app-layout>