@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block text-xs font-medium text-muted']) }}>
    {{ $value ?? $slot }}
</label>