@props(['report'])

<article class="group card flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <a href="{{ route('public.reports.show', $report) }}" class="relative block h-48 w-full overflow-hidden bg-cream-200">
        @if ($report->photo_path)
            <img src="{{ asset('storage/'.$report->photo_path) }}"
                 alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cream-100 via-cream-200 to-clay-100/60 text-clay-300">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
        @endif

        <span class="absolute left-3 top-3 badge shadow-sm ring-1 ring-white/50 backdrop-blur {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-clay-600/90 text-white' : 'bg-sage-600/90 text-white' }}">
            {{ $report->type->label() }}
        </span>
        <span class="absolute right-3 top-3">
            <x-report-status-badge :status="$report->status" class="shadow-sm ring-1 ring-white/50 backdrop-blur" />
        </span>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <p class="eyebrow">{{ $report->category->name }}</p>

        <h3 class="mt-2 text-base font-semibold leading-snug text-stone-900">
            <a href="{{ route('public.reports.show', $report) }}" class="transition group-hover:text-clay-800">
                {{ $report->title }}
            </a>
        </h3>

        <p class="mt-2 flex items-center gap-1.5 text-xs text-stone-500">
            <svg class="h-3.5 w-3.5 shrink-0 text-clay-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            <span class="truncate">
                {{ $report->location->name }}
                @if ($report->location_detail)
                    · {{ $report->location_detail }}
                @endif
            </span>
        </p>

        <p class="mt-3 line-clamp-2 flex-1 text-sm leading-relaxed text-stone-600">
            {{ \Illuminate\Support\Str::limit($report->description, 110) }}
        </p>

        <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-4 text-xs">
            <span class="text-stone-500">{{ $report->incident_date->translatedFormat('d M Y') }}</span>
            <a href="{{ route('public.reports.show', $report) }}" class="font-semibold text-clay-700 transition group-hover:text-clay-900">
                {{ __('Lihat detail') }} <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</article>
