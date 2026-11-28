@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2.5 border-l-4 border-sky-300 text-start text-sm font-semibold text-white bg-white/10 focus:outline-none transition duration-150'
            : 'block w-full ps-3 pe-4 py-2.5 border-l-4 border-transparent text-start text-sm font-medium text-blue-100/85 hover:text-white hover:bg-white/5 hover:border-blue-300/50 focus:outline-none transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
