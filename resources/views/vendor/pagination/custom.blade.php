@if ($paginator->hasPages())
<nav class="kasirku-pagination">
    <div class="pagination-info">
        Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ $paginator->total() }}</strong> data
    </div>

    <div class="pagination-controls">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <button class="page-btn disabled" disabled>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-btn dots">···</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button class="page-btn active" disabled>{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        @else
            <button class="page-btn disabled" disabled>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        @endif

    </div>
</nav>

<style>
.kasirku-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 18px;
    flex-wrap: wrap;
    gap: 12px;
}

.pagination-info {
    font-size: 0.78rem;
    color: var(--text-muted);
}
.pagination-info strong {
    color: var(--text);
    font-weight: 700;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 4px;
}

.page-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    font-family: 'Plus Jakarta Sans', sans-serif;
    border: 1.5px solid var(--border);
    background: #fff;
    color: var(--text-md, #4a3530);
    text-decoration: none;
    cursor: pointer;
    transition: all 0.18s ease;
    line-height: 1;
}

.page-btn:hover:not(.active):not(.disabled):not(.dots) {
    border-color: var(--brown, #5c1a0e);
    color: var(--brown, #5c1a0e);
    background: #fdf6f0;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(92,26,14,0.12);
}

.page-btn.active {
    background: var(--brown, #5c1a0e);
    border-color: var(--brown, #5c1a0e);
    color: #fff;
    cursor: default;
    box-shadow: 0 2px 8px rgba(92,26,14,0.25);
}

.page-btn.disabled {
    opacity: 0.35;
    cursor: not-allowed;
    background: var(--muted, #f0e8e2);
    border-color: var(--border, #e2d5cc);
}

.page-btn.dots {
    border: none;
    background: none;
    color: var(--text-muted);
    cursor: default;
    letter-spacing: 1px;
    font-size: 0.9rem;
}
</style>
@endif
