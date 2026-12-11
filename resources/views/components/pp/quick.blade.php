@props(['items'])

<div class="pp-quick">
    @foreach ($items as [$label, $href, $icon, $color])
        <a href="{{ $href }}" class="{{ $color }}"><i class="bi {{ $icon }}"></i> {{ $label }}</a>
    @endforeach
</div>
