@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Navigasi halaman') }}" class="flex items-center justify-between gap-3">

        @if ($paginator->onFirstPage())
            <span aria-disabled="true"
                  class="inline-flex h-9 items-center gap-1.5 rounded-full border border-stone-200 bg-white/60 px-4 text-sm font-medium text-stone-300">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                {{ __('Sebelumnya') }}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="inline-flex h-9 items-center gap-1.5 rounded-full border border-stone-300 bg-white/80 px-4 text-sm font-medium text-stone-600 transition hover:border-stone-400 hover:bg-white hover:text-clay-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                {{ __('Sebelumnya') }}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="inline-flex h-9 items-center gap-1.5 rounded-full border border-stone-300 bg-white/80 px-4 text-sm font-medium text-stone-600 transition hover:border-stone-400 hover:bg-white hover:text-clay-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-400">
                {{ __('Berikutnya') }}
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
            </a>
        @else
            <span aria-disabled="true"
                  class="inline-flex h-9 items-center gap-1.5 rounded-full border border-stone-200 bg-white/60 px-4 text-sm font-medium text-stone-300">
                {{ __('Berikutnya') }}
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
            </span>
        @endif

    </nav>
@endif
