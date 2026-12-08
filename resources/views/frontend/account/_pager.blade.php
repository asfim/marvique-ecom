@if($paginator->hasPages())
    <nav class="mv-blog-pager" aria-label="Pages">
        @if($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}">&larr; Newer</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}">Older &rarr;</a>
        @endif
    </nav>
@endif
