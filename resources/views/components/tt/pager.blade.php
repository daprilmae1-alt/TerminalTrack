@props(['p'])
<div class="pager">
    <span>Showing {{ $p->count() ? $p->firstItem() : 0 }}–{{ $p->count() ? $p->lastItem() : 0 }} of {{ $p->total() }}</span>
    @if ($p->hasPages())
    <div>
        @if ($p->onFirstPage())<b class="off">‹</b>@else<a href="{{ $p->previousPageUrl() }}">‹</a>@endif
        @foreach (range(1, $p->lastPage()) as $n)
            @if ($n === $p->currentPage())<b class="on">{{ $n }}</b>@else<a href="{{ $p->url($n) }}">{{ $n }}</a>@endif
        @endforeach
        @if ($p->hasMorePages())<a href="{{ $p->nextPageUrl() }}">›</a>@else<b class="off">›</b>@endif
    </div>
    @endif
</div>
