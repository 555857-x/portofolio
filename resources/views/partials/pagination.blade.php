{{-- Pagination halaman publik. URL tiap halaman sudah membawa query string
     karena controller memanggil withQueryString(). --}}
@if ($paginator->hasPages())
    <nav class="pf-pager" aria-label="Pagination">
        <span class="pf-mono pf-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        <ul class="pf-pager__pages">
            @if ($paginator->onFirstPage())
                <li><span class="is-disabled" aria-hidden="true">&larr;</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">&larr;</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="is-disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="is-current" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">&rarr;</a></li>
            @else
                <li><span class="is-disabled" aria-hidden="true">&rarr;</span></li>
            @endif
        </ul>
    </nav>
@endif
