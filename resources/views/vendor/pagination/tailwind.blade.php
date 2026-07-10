@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="laurin-panel flex flex-col gap-4 rounded-[1.75rem] p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">
        <div class="rounded-2xl bg-white/70 px-4 py-3 text-sm font-semibold text-slate-500">
            @if ($paginator->firstItem())
                Showing <span class="font-black text-slate-800">{{ $paginator->firstItem() }}</span>
                to <span class="font-black text-slate-800">{{ $paginator->lastItem() }}</span>
                of <span class="font-black text-slate-800">{{ $paginator->total() }}</span>
            @else
                Showing 0 results
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex min-h-11 items-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-black text-slate-300">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="laurin-interactive inline-flex min-h-11 items-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-700 focus:outline-none">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex min-h-11 items-center rounded-2xl px-3 py-2 text-sm font-black text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-2xl bg-slate-950 px-3 py-2 text-sm font-black text-white shadow-lg shadow-slate-950/20">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="laurin-interactive inline-flex min-h-11 min-w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white px-3 py-2 text-sm font-black text-slate-700 focus:outline-none">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="laurin-interactive inline-flex min-h-11 items-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-700 focus:outline-none">Next</a>
            @else
                <span aria-disabled="true" class="inline-flex min-h-11 items-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-black text-slate-300">Next</span>
            @endif
        </div>
    </nav>
@endif
