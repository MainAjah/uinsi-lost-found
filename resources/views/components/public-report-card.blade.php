@props(['report'])

<article class="group card relative flex items-stretch gap-4 overflow-hidden p-3 transition duration-300 hover:shadow-lift sm:gap-5">
    <a href="{{ route('public.reports.show', $report) }}"
       class="relative block h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-cream-200 sm:h-28 sm:w-36">
        @if ($report->photo_path)
            <img src="{{ asset('storage/'.$report->photo_path) }}"
                 alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-cream-100 via-cream-200 to-clay-100/60 text-clay-300">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
        @endif
    </a>

    <div class="flex min-w-0 flex-1 flex-col py-0.5">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="badge {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-clay-600 text-white' : 'bg-sage-600 text-white' }}">
                {{ $report->type->label() }}
            </span>
            <x-report-status-badge :status="$report->status" />
            <span class="hidden text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-400 sm:inline">
                {{ $report->category->name }}
            </span>
        </div>

        <h3 class="mt-1.5 truncate text-sm font-semibold leading-snug text-stone-900 sm:text-[15px]">
            <a href="{{ route('public.reports.show', $report) }}" class="transition group-hover:text-clay-800">
                {{ $report->title }}
            </a>
        </h3>

        <p class="mt-1 hidden line-clamp-1 text-xs leading-relaxed text-stone-600 sm:block">
            {{ \Illuminate\Support\Str::limit($report->description, 140) }}
        </p>

        <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-1.5 text-xs text-stone-500">
            <span class="inline-flex min-w-0 items-center gap-1">
                <svg class="h-3.5 w-3.5 shrink-0 text-clay-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span class="truncate">{{ $report->location->name }}</span>
            </span>
            <span>{{ $report->incident_date->translatedFormat('d M Y') }}</span>
        </div>
    </div>

    <a href="{{ route('public.reports.show', $report) }}"
       class="hidden shrink-0 self-center pe-2 text-xs font-semibold text-clay-700 transition group-hover:text-clay-900 md:block">
        {{ __('Lihat detail') }} <span aria-hidden="true">→</span>
    </a>
</article>
