@props(['data', 'label' => 'Total'])

@php
    $palette = ['#0a84ff', '#10b981', '#fbbf24', '#8b5cf6', '#f43f5e', '#06b6d4'];
    $data    = collect($data);
    $total   = (int) $data->sum();
    $acc = 0; $stops = [];
    foreach ($data->values() as $i => $n) {
        $from = $total ? $acc / $total * 100 : 0;
        $acc += $n;
        $to   = $total ? $acc / $total * 100 : 0;
        $stops[] = $palette[$i % count($palette)] . " {$from}% {$to}%";
    }
    $bg = $total ? 'conic-gradient(' . implode(',', $stops) . ')' : '#e1effa';
@endphp

<div class="pp-donut">
    <div class="pp-donut__ring" style="background:{{ $bg }}">
        <div><b>{{ $total }}</b><small>{{ $label }}</small></div>
    </div>
    <ul class="pp-legend">
        @forelse ($data as $name => $n)
            <li><i style="background:{{ $palette[$loop->index % count($palette)] }}"></i>{{ ucwords(str_replace('_', ' ', $name)) }}
                <span>{{ $n }} ({{ $total ? round($n / $total * 100) : 0 }}%)</span></li>
        @empty
            <li>No data yet</li>
        @endforelse
    </ul>
</div>
