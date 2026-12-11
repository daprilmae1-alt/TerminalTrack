@props(['items'])
<div class="card"><h3>🔗 Quick Actions</h3><div class="qa">
@php $cs = ['in', 'ok', 'pu', 'er']; @endphp
@foreach ($items as $k => [$icon, $label, $target])
    @if (str_starts_with($target, '#'))
        <button type="button" class="{{ $cs[$k % 4] }}" onclick="document.getElementById('{{ substr($target, 1) }}').showModal()">{{ $icon }} {{ $label }}</button>
    @else
        <a href="{{ $target }}" class="{{ $cs[$k % 4] }}">{{ $icon }} {{ $label }}</a>
    @endif
@endforeach
</div></div>
