<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex h-[50px] items-center justify-center rounded-xl border border-line bg-white px-6 text-sm font-semibold text-maroon-500 transition hover:bg-cream-200 focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>