{{--
    Pagination aksesibel. Sudah dijadikan default di AppServiceProvider, jadi cukup:
        {{ $jobs->links() }}
    Query string filter ikut terbawa jika di controller memakai ->withQueryString().
--}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        <ul>
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagination__disabled" aria-disabled="true">‹ Sebelumnya</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagination__dots" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"><span class="sr-only">Halaman </span>{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"><span class="sr-only">Halaman </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
                @else
                    <span class="pagination__disabled" aria-disabled="true">Berikutnya ›</span>
                @endif
            </li>
        </ul>
        <p class="pagination__summary">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
        </p>
    </nav>
@endif
