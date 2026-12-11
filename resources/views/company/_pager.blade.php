@if($paginator->total())
  <div class="tt-pager">
    <span>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
    @if($paginator->hasPages())
      <div class="tt-pager__nav">
        @if($paginator->onFirstPage())<span>‹</span>@else<a href="{{ $paginator->previousPageUrl() }}">‹</a>@endif
        @for($p = max(1, $paginator->currentPage() - 2); $p <= min($paginator->lastPage(), $paginator->currentPage() + 2); $p++)
          @if($p === $paginator->currentPage())<span class="is-current">{{ $p }}</span>@else<a href="{{ $paginator->url($p) }}">{{ $p }}</a>@endif
        @endfor
        @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">›</a>@else<span>›</span>@endif
      </div>
    @endif
  </div>
@endif
