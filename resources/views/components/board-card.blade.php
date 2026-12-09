@props(['report'])

@php
    $rotations = [-1.8, 1.1, -0.6, 1.7, -1.2, 0.5, -1.5, 1.4];
    $rotation = $rotations[$report->id % count($rotations)];
@endphp

<div class="relative pt-1" style="transform: rotate({{ $rotation }}deg);">
    <span class="absolute left-1/2 top-0 z-10 h-2.5 w-2.5 -translate-x-1/2 rounded-full bg-clay-600 shadow-sm ring-2 ring-clay-900/20" aria-hidden="true"></span>

    <a href="{{ route('public.reports.show', $report) }}"
       class="group block rounded-md border border-stone-200/80 bg-cream-50 p-2 pt-3 shadow-[0_6px_16px_-8px_rgba(68,52,39,0.45)] transition duration-200 hover:shadow-lift focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-500">
        <div class="aspect-[4/3] overflow-hidden rounded bg-cream-200">
            <x-report-photo :report="$report"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" />
        </div>

        <p class="mt-2 line-clamp-2 text-xs font-semibold leading-snug text-stone-900 group-hover:text-clay-800">
            {{ $report->title }}
        </p>

        <p class="mt-1 text-[11px] text-stone-500">
            {{ $report->incident_date->translatedFormat('d M Y') }}
        </p>
    </a>
</div>
