@props(['matches'])

@if ($matches->isNotEmpty())
    <section class="rounded-2xl border border-sage-200/80 bg-sage-50/50 p-6 shadow-soft">
        <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sage-100 text-sage-700 ring-1 ring-sage-200/70">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                </svg>
            </span>
            <div>
                <h3 class="font-display text-lg font-semibold text-stone-900">
                    {{ __('Kemungkinan Kecocokan (Perkiraan)') }}
                </h3>
                <p class="mt-1 text-xs leading-relaxed text-stone-600">
                    {{ __('Rekomendasi ini dihitung dari kesamaan kategori, kata kunci judul, lokasi, dan kedekatan tanggal. Ini hanya kemungkinan awal, bukan kepastian kecocokan.') }}
                </p>
            </div>
        </div>

        <ul class="mt-5 divide-y divide-sage-200/60">
            @foreach ($matches as $match)
                @php($item = $match['report'])
                <li class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge bg-white text-sage-800 ring-1 ring-inset ring-sage-200">
                                {{ $item->type->label() }}
                            </span>
                            <span class="text-xs text-stone-500">
                                {{ implode(' · ', $match['reasons']) }}
                            </span>
                        </div>
                        <a href="{{ route('public.reports.show', $item) }}"
                           class="mt-1.5 block truncate text-sm font-semibold text-stone-900 transition hover:text-clay-800">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-stone-500">
                            {{ $item->category->name }} · {{ $item->location->name }} · {{ $item->incident_date->translatedFormat('d M Y') }}
                        </p>
                    </div>

                    <a href="{{ route('public.reports.show', $item) }}" class="btn btn-secondary btn-sm">
                        {{ __('Lihat') }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
