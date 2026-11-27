@props(['report'])

<article class="flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
    @if ($report->photo_path)
        <a href="{{ route('public.reports.show', $report) }}" class="block h-44 w-full overflow-hidden bg-gray-100">
            <img src="{{ asset('storage/'.$report->photo_path) }}"
                 alt="{{ __('Foto :barang', ['barang' => $report->title]) }}"
                 class="h-full w-full object-cover">
        </a>
    @else
        <a href="{{ route('public.reports.show', $report) }}" class="flex h-44 w-full items-center justify-center bg-gray-50 text-gray-300">
            <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
        </a>
    @endif

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $report->type === \App\Enums\ReportType::Lost ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-800' }}">
                {{ $report->type->label() }}
            </span>
            <x-report-status-badge :status="$report->status" />
        </div>

        <h3 class="mt-3 text-base font-semibold text-gray-900">
            <a href="{{ route('public.reports.show', $report) }}" class="hover:text-indigo-700">
                {{ $report->title }}
            </a>
        </h3>

        <p class="mt-1 text-xs text-gray-500">
            {{ $report->category->name }} · {{ $report->location->name }}
            @if ($report->location_detail)
                ({{ $report->location_detail }})
            @endif
        </p>

        <p class="mt-2 line-clamp-2 text-sm text-gray-600">
            {{ \Illuminate\Support\Str::limit($report->description, 110) }}
        </p>

        <div class="mt-auto flex items-center justify-between pt-4 text-xs text-gray-500 border-t border-gray-100">
            <span>{{ $report->incident_date->translatedFormat('d M Y') }}</span>
            <a href="{{ route('public.reports.show', $report) }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                {{ __('Lihat Detail →') }}
            </a>
        </div>
    </div>
</article>
