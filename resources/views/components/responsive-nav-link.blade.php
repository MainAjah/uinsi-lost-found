@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl bg-clay-50 px-3 py-2.5 text-start text-base font-semibold text-clay-800 ring-1 ring-clay-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 transition duration-150 ease-in-out'
            : 'block w-full rounded-xl px-3 py-2.5 text-start text-base font-medium text-stone-600 hover:bg-white hover:text-stone-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
