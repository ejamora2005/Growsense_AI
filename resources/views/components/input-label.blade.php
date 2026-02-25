@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-emerald-900/80']) }}>
    {{ $value ?? $slot }}
</label>
