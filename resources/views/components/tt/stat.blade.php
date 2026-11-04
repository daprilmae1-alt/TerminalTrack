@props(['icon', 'color' => 'in', 'label', 'value', 'note' => null])
<div class="card stat"><div class="ic {{ $color }}">{{ $icon }}</div><div><small>{{ $label }}</small><b>{{ $value }}</b>@if($note)<em>{{ $note }}</em>@endif</div></div>
