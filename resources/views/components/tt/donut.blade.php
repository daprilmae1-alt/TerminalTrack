@props(['items', 'label' => 'Total'])
@php
    $items = array_filter($items);
    $colors = ['#0a7cff', '#0d9b73', '#f5c04a', '#7a4ce0', '#e0334c'];
    $total = array_sum($items); $acc = 0; $i = 0; $stops = [];
    foreach ($items as $l => $c) { $from = $acc; $acc += $c / $total * 100; $stops[] = $colors[$i++ % 5]." {$from}% {$acc}%"; }
    $bg = $total ? 'conic-gradient('.implode(',', $stops).')' : '#cbd5e1';
@endphp
<div class="donut">
    <div class="ring" style="background:{{ $bg }}"><span><div><b>{{ $total }}</b>{{ $label }}</div></span></div>
    <div class="lg">@php $i = 0; @endphp
        @foreach ($items as $l => $c)
            <div><i style="background:{{ $colors[$i++ % 5] }}"></i>{{ $l }} – {{ $c }} ({{ round($c / $total * 100) }}%)</div>
        @endforeach
    </div>
</div>
