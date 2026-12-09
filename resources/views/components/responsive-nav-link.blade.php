@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl bg-white px-3 py-2 text-start text-sm font-semibold text-[#3a8562] border border-[#e3e2d8] transition-colors'
            : 'block w-full rounded-xl px-3 py-2 text-start text-sm font-medium text-[#55655c] hover:bg-white/70 hover:text-[#15261d] transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
