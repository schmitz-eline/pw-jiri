@props([
    'results',
])

@if($paginator->hasPages())
    <div role="navigation" aria-label="Pagination" class="pagination">
        <p class="pagination__info">
            {{ __('pagination.info', [
                'results' => $results,
                'min' => $paginator->firstItem(),
                'max' => $paginator->lastItem(),
                'total' => $paginator->total()
            ]) }}
        </p>

        <div class="pagination__actions">
            @if($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-hidden="true"
                    aria-label="{{ __('pagination.previous') }}"
                    class="pagination__btn pagination__btn--disabled"
                >
                    ←
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="{{ __('pagination.previous') }}"
                    class="pagination__btn"
                >
                    ←
                </a>
            @endif

            @foreach($elements as $element)
                @foreach($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="pagination__page pagination__page--current"
                        >
                        {{ $page }}
                    </span>
                    @else
                        <a href="{{ $url }}"
                           aria-label="{{ __('pagination.go_to_page', ['page' => $page]) }}"
                           class="pagination__page"
                        >
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endforeach

            @if($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="{{ __('pagination.next') }}"
                    class="pagination__btn"
                >
                    →
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-hidden="true"
                    aria-label="{{ __('pagination.next') }}"
                    class="pagination__btn pagination__btn--disabled"
                >
                    →
                </span>
            @endif
        </div>
    </div>
@endif
