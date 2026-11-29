@if($paginator->lastPage() > 1)
    @php
        $paginator->appends($query);
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $firstVisiblePage = max(1, $currentPage - 1);
        $lastVisiblePage = min($lastPage, $currentPage + 1);
    @endphp

    <div class="student-evaluation-feedback-pagination" data-ajax-pagination="feedback">
        <span class="student-evaluation-feedback-pagination__info">
            Hiển thị {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} / {{ $paginator->total() }} phản hồi
        </span>
        <nav aria-label="Phân trang phản hồi buổi học" class="student-evaluation-feedback-pagination__nav">
            @if($paginator->onFirstPage())
                <span class="student-evaluation-feedback-pagination__control is-disabled" aria-hidden="true">‹</span>
            @else
                <a
                    class="student-evaluation-feedback-pagination__control"
                    href="{{ $paginator->previousPageUrl() }}"
                    aria-label="Trang phản hồi trước"
                >‹</a>
            @endif

            @if($firstVisiblePage > 1)
                <a class="student-evaluation-feedback-pagination__page" href="{{ $paginator->url(1) }}">1</a>
                @if($firstVisiblePage > 2)
                    <span class="student-evaluation-feedback-pagination__ellipsis" aria-hidden="true">…</span>
                @endif
            @endif

            @for($page = $firstVisiblePage; $page <= $lastVisiblePage; $page++)
                @if($page === $currentPage)
                    <span class="student-evaluation-feedback-pagination__page is-current" aria-current="page">{{ $page }}</span>
                @else
                    <a class="student-evaluation-feedback-pagination__page" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if($lastVisiblePage < $lastPage)
                @if($lastVisiblePage < $lastPage - 1)
                    <span class="student-evaluation-feedback-pagination__ellipsis" aria-hidden="true">…</span>
                @endif
                <a class="student-evaluation-feedback-pagination__page" href="{{ $paginator->url($lastPage) }}">{{ $lastPage }}</a>
            @endif

            @if($paginator->hasMorePages())
                <a
                    class="student-evaluation-feedback-pagination__control"
                    href="{{ $paginator->nextPageUrl() }}"
                    aria-label="Trang phản hồi sau"
                >›</a>
            @else
                <span class="student-evaluation-feedback-pagination__control is-disabled" aria-hidden="true">›</span>
            @endif
        </nav>
    </div>
@endif
