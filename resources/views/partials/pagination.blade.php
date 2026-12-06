{{--
    Pagination aksesibel (Bootstrap 5 + tema Able). Sudah dijadikan default di AppServiceProvider, jadi cukup:
        {{ $jobs->links() }}
    Query string filter ikut terbawa jika di controller memakai ->withQueryString().
--}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        <ul class="d-flex flex-wrap align-items-center gap-2 list-unstyled mb-0">
            <li class="page-item @if ($paginator->onFirstPage()) disabled @endif">
                @if ($paginator->onFirstPage())
                    <span class="pagination__disabled page-link" aria-disabled="true">‹ Sebelumnya</span>
                @else
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="pagination__dots" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="page-item @if ($page == $paginator->currentPage()) active @endif">
                            @if ($page == $paginator->currentPage())
                                <span class="page-link" aria-current="page"><span class="sr-only visually-hidden">Halaman </span>{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $url }}"><span class="sr-only visually-hidden">Halaman </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li class="page-item @if (! $paginator->hasMorePages()) disabled @endif">
                @if ($paginator->hasMorePages())
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
                @else
                    <span class="pagination__disabled page-link" aria-disabled="true">Berikutnya ›</span>
                @endif
            </li>
        </ul>
        <p class="pagination__summary">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
        </p>
    </nav>
@endif
