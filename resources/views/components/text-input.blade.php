@props(['disabled' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => 'w-full border border-emerald-950/18 bg-white/95 text-emerald-950 rounded-xl px-3.5 py-2.5 shadow-sm transition focus:border-emerald-500 focus:ring-emerald-500',
    ]) !!}
>
