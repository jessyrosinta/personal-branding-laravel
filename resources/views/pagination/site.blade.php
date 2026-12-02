{{-- Tampilan paginasi: Sebelumnya, nomor halaman, Berikutnya. Dipakai otomatis lewat Paginator::defaultView(). --}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        <p class="pagination__summary">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <ul class="pagination__list">
            @if ($paginator->onFirstPage())
                <li><span class="pagination__item is-disabled" aria-disabled="true">Sebelumnya</span></li>
            @else
                <li><a class="pagination__item" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagination__item is-gap" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pagination__item is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="pagination__item" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a class="pagination__item" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a></li>
            @else
                <li><span class="pagination__item is-disabled" aria-disabled="true">Berikutnya</span></li>
            @endif
        </ul>
    </nav>
@endif
