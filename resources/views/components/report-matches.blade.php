@props(['matches'])

@if ($matches->isNotEmpty())
    <section class="rounded-lg border border-indigo-100 bg-white p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-base font-semibold text-gray-900">
                {{ __('Kemungkinan Kecocokan (Perkiraan)') }}
            </h3>
            <p class="mt-1 text-xs text-gray-500">
                {{ __('Rekomendasi ini dihitung dari kesamaan kategori, kata kunci judul, lokasi, dan kedekatan tanggal. Ini hanya kemungkinan awal, bukan kepastian kecocokan.') }}
            </p>
        </div>

        <ul class="divide-y divide-gray-100">
            @foreach ($matches as $match)
                @php($item = $match['report'])
                <li class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                                {{ $item->type->label() }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ implode(' · ', $match['reasons']) }}
                            </span>
                        </div>
                        <a href="{{ route('public.reports.show', $item) }}"
                           class="mt-1 block truncate text-sm font-semibold text-gray-900 hover:text-indigo-700">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-gray-500">
                            {{ $item->category->name }} · {{ $item->location->name }} · {{ $item->incident_date->translatedFormat('d M Y') }}
                        </p>
                    </div>

                    <a href="{{ route('public.reports.show', $item) }}"
                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        {{ __('Lihat') }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
