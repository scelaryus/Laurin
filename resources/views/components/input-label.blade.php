@props(['value'])

<label {{ $attributes->merge(['class' => 'laurin-label']) }}>
    {{ $value ?? $slot }}
</label>
