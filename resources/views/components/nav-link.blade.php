@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center whitespace-nowrap rounded-full bg-white px-3.5 py-2 text-sm font-semibold leading-5 text-clay-800 shadow-sm ring-1 ring-stone-200/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 transition duration-150 ease-in-out'
            : 'inline-flex items-center whitespace-nowrap rounded-full px-3.5 py-2 text-sm font-medium leading-5 text-stone-600 hover:bg-white/70 hover:text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
