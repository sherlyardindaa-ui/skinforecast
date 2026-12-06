<select {{ $attributes->merge(['class' => 'block h-[54px] w-full rounded-[10px] border border-line bg-white px-4 pr-10 text-sm text-ink shadow-none focus:border-maroon-500 focus:ring-1 focus:ring-maroon-500']) }}>
    {{ $slot }}
</select>