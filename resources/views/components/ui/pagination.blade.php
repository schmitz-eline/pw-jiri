@props([
    'results',
])

@php
    $current_page = $paginator->currentPage();
    $last_page = $paginator->lastPage();
    $start_page = floor(($current_page - 1) / 5) * 5 + 1;
    $end_page = min($start_page + 4, $last_page);
@endphp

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
            @if(!$paginator->onFirstPage())
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="{{ __('pagination.previous') }}"
                    class="pagination__btn"
                >
                    <x-icons.back width="40" height="40" color="var(--color-ash-brown)"/>
                </a>
            @endif

            @if($start_page > 1)
                <a href="{{ $paginator->url(1) }}"
                   aria-label="{{ __('pagination.go_to_page', ['page' => 1]) }}"
                   class="pagination__page"
                >
                    1
                </a>
                <span class="text-ash-brown" aria-hidden="true">…</span>
            @endif

            @for($page = $start_page; $page <= $end_page; $page++)
                @if ($page == $current_page)
                    <span
                        aria-current="page"
                        class="pagination__page pagination__page--current"
                    >
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       aria-label="{{ __('pagination.go_to_page', ['page' => $page]) }}"
                       class="pagination__page"
                    >
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if($end_page < $last_page)
                <span class="text-ash-brown" aria-hidden="true">…</span>
                <a href="{{ $paginator->url($last_page) }}"
                   aria-label="{{ __('pagination.go_to_page', ['page' => $last_page]) }}"
                   class="pagination__page"
                >
                    {{ $last_page }}
                </a>
            @endif

            @if($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="{{ __('pagination.next') }}"
                    class="pagination__btn"
                >
                    <x-icons.next width="40" height="40" color="var(--color-ash-brown)"/>
                </a>
            @endif
        </div>
    </div>
@endif
