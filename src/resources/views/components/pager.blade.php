{{-- ページ送り。$events->links('components.pager') で使う --}}
@if ($paginator->hasPages())
    <nav class="pager" aria-label="ページ">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="前のページ">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="前のページ">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-disabled="true">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="次のページ">›</a>
        @else
            <span aria-disabled="true" aria-label="次のページ">›</span>
        @endif
    </nav>
@endif
