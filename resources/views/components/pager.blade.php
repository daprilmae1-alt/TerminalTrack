@props(['from' => 1, 'to' => 1, 'total' => 0, 'label' => 'records'])

<div class="tt-pager">
    <span>Showing {{ $from }}-{{ $to }} of {{ $total }} {{ $label }}</span>
    <div class="tt-pager__nav">
        <span aria-label="Previous"><i class="bi bi-chevron-left"></i></span>
        <span class="is-current">1</span>
        <span aria-label="Next"><i class="bi bi-chevron-right"></i></span>
    </div>
</div>
