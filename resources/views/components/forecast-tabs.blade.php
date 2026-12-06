@props(['active' => 'today'])

<div class="flex flex-wrap gap-3">
    <a href="{{ route('dashboard') }}"
       class="inline-flex h-12 items-center rounded-xl px-10 text-[13px] font-semibold transition {{ $active === 'today' ? 'bg-maroon-500 text-white hover:bg-maroon-600' : 'border border-line bg-white text-maroon-500 hover:bg-cream-200' }}">
        Hari ini
    </a>
    <a href="{{ route('forecast.index') }}"
       class="inline-flex h-12 items-center rounded-xl px-10 text-[13px] font-semibold transition {{ $active === 'days' ? 'bg-maroon-500 text-white hover:bg-maroon-600' : 'border border-line bg-white text-maroon-500 hover:bg-cream-200' }}">
        Beberapa hari ke depan
    </a>
</div>