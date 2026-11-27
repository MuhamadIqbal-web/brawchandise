@if ($paginator->hasPages())
    <nav aria-label="Halaman" class="flex gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="pg opacity-40" aria-label="Sebelumnya">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pg" aria-label="Sebelumnya">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pg border-transparent bg-transparent">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pg pg-on" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pg">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pg" aria-label="Berikutnya">›</a>
        @else
            <span class="pg opacity-40" aria-label="Berikutnya">›</span>
        @endif
    </nav>
@endif