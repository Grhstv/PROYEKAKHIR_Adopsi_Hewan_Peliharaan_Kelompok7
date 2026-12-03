@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#405447]']) }}>
    {{ $value ?? $slot }}
</label>
