@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block h-[54px] w-full rounded-[10px] border border-line bg-white px-4 text-sm text-ink shadow-none placeholder:text-muted/60 focus:border-maroon-500 focus:ring-1 focus:ring-maroon-500']) }}>