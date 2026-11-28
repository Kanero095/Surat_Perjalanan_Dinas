@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-1.5 px-3 h-14 border-b-2 border-sky-300 bg-white/10 text-sm font-semibold text-white focus:outline-none transition duration-150'
            : 'inline-flex items-center gap-1.5 px-3 h-14 border-b-2 border-transparent text-sm font-medium text-blue-100/85 hover:text-white hover:bg-white/5 hover:border-blue-300/50 focus:outline-none transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
