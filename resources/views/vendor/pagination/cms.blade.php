@if ($paginator->hasPages())
    <nav class="cms-pagination" role="navigation" aria-label="Paginación">
        @if ($paginator->onFirstPage())
            <span class="cms-page is-disabled" aria-disabled="true" aria-label="Página anterior">&lsaquo;</span>
        @else
            <a class="cms-page" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="cms-page is-disabled" aria-disabled="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="cms-page is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="cms-page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="cms-page" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">&rsaquo;</a>
        @else
            <span class="cms-page is-disabled" aria-disabled="true" aria-label="Página siguiente">&rsaquo;</span>
        @endif
    </nav>
@endif
