@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Halaman">
        <p class="hidden text-sm text-slate-500 sm:block">
            Menampilkan <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span>
        </p>

        <div class="flex flex-1 items-center justify-between gap-1 sm:flex-none sm:justify-end">
            @php $base = 'grid h-9 min-w-9 place-items-center rounded-lg px-2 text-sm font-semibold'; @endphp

            @if ($paginator->onFirstPage())
                <span class="{{ $base }} text-slate-300"><x-icon name="chevron-left" class="size-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="{{ $base }} text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50" aria-label="Sebelumnya"><x-icon name="chevron-left" class="size-4" /></a>
            @endif

            <span class="px-2 text-sm text-slate-500 sm:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="{{ $base }} text-slate-400">…</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="{{ $base }} bg-brand-600 text-white" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $base }} text-slate-600 hover:bg-slate-100">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="{{ $base }} text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50" aria-label="Berikutnya"><x-icon name="chevron-right" class="size-4" /></a>
            @else
                <span class="{{ $base }} text-slate-300"><x-icon name="chevron-right" class="size-4" /></span>
            @endif
        </div>
    </nav>
@endif
