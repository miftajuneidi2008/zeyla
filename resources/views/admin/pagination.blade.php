{{-- Dashboard pagination: "Showing 1-10 of 24" plus Previous / page numbers / Next --}}
@if ($paginator->total() > 0)
    @php
        $btn = 'grid h-10 min-w-10 place-items-center rounded-full px-3 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal';
    @endphp

    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-sm text-slate-500">
            Showing <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>
            to <span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-ink">{{ $paginator->total() }}</span> messages
        </p>

        @if ($paginator->hasPages())
            <ul class="flex items-center gap-1">
                {{-- Previous --}}
                <li>
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" class="{{ $btn }} cursor-not-allowed bg-white px-4 text-slate-300 ring-1 ring-slate-900/5">Previous</span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} bg-white px-4 text-ink ring-1 ring-slate-900/10 hover:bg-slate-50">Previous</a>
                    @endif
                </li>

                {{-- Page numbers (only the current one on small screens) --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="hidden sm:block"><span class="{{ $btn }} text-slate-400">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li><span aria-current="page" class="{{ $btn }} bg-ink text-white">{{ $page }}</span></li>
                            @else
                                <li class="hidden sm:block">
                                    <a href="{{ $url }}" aria-label="Go to page {{ $page }}" class="{{ $btn }} text-slate-600 hover:bg-white hover:text-ink">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                <li>
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} bg-white px-4 text-ink ring-1 ring-slate-900/10 hover:bg-slate-50">Next</a>
                    @else
                        <span aria-disabled="true" class="{{ $btn }} cursor-not-allowed bg-white px-4 text-slate-300 ring-1 ring-slate-900/5">Next</span>
                    @endif
                </li>
            </ul>
        @endif
    </nav>
@endif
