@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Navigasi halaman') }}"
         class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-stone-600">
            {{ __('Menampilkan :dari–:sampai dari :total hasil', [
                'dari' => $paginator->firstItem(),
                'sampai' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ]) }}
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('Sebelumnya') }}"
                      class="inline-flex h-9 items-center justify-center rounded-full border border-stone-200 bg-white/60 px-3 text-sm font-medium text-stone-300">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('Sebelumnya') }}"
                   class="inline-flex h-9 items-center justify-center rounded-full border border-stone-300 bg-white/80 px-3 text-sm font-medium text-stone-600 transition hover:border-stone-400 hover:bg-white hover:text-clay-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span aria-disabled="true"
                          class="inline-flex h-9 min-w-9 items-center justify-center rounded-full px-2 text-sm font-medium text-stone-400">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex h-9 min-w-9 items-center justify-center rounded-full bg-clay-600 px-2 text-sm font-semibold text-white shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Ke halaman :page', ['page' => $page]) }}"
                               class="inline-flex h-9 min-w-9 items-center justify-center rounded-full border border-stone-200 bg-white/70 px-2 text-sm font-medium text-stone-600 transition hover:border-stone-300 hover:bg-white hover:text-clay-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('Berikutnya') }}"
                   class="inline-flex h-9 items-center justify-center rounded-full border border-stone-300 bg-white/80 px-3 text-sm font-medium text-stone-600 transition hover:border-stone-400 hover:bg-white hover:text-clay-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('Berikutnya') }}"
                      class="inline-flex h-9 items-center justify-center rounded-full border border-stone-200 bg-white/60 px-3 text-sm font-medium text-stone-300">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
