<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex h-[50px] items-center justify-center rounded-xl bg-maroon-500 px-6 text-sm font-semibold text-white transition hover:bg-maroon-600 focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>