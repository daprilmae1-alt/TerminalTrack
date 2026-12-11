@props(['label', 'value', 'icon' => 'bi-circle', 'color' => 'blue', 'sub' => null])

<div class="pp-stat pp-stat--{{ $color }}">
    <span class="pp-stat__ico"><i class="bi {{ $icon }}"></i></span>
    <div>
        <div class="pp-stat__label">{{ $label }}</div>
        <div class="pp-stat__value">{{ $value }}</div>
        @if ($sub)<div class="pp-stat__sub">{{ $sub }}</div>@endif
    </div>
</div>
