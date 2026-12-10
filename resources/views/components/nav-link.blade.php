@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center whitespace-nowrap rounded-full bg-white px-3.5 py-2 text-sm font-medium text-[#15261d] shadow-sm border border-[#e3e2d8] transition-colors'
            : 'inline-flex items-center whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-medium text-[#55655c] hover:text-[#15261d] hover:bg-white/60 transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
