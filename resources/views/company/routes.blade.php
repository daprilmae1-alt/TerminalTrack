@extends('layouts.portal')
@section('title', 'Routes & Fares')
@section('content')
<x-tt.hero title="Routes & Fares" text="Manage your routes, stops and fares with ease."/>
<div class="lay">
    <div class="card"><h3>🧭 Route</h3>
        <form method="GET" action="{{ route('company.routes.index') }}">
            <label>Select route</label>
            <select name="route" onchange="this.form.submit()">@foreach ($routes as $r)<option value="{{ $r->id }}" @selected($route && $route->id === $r->id)>{{ $r->name }}</option>@endforeach</select>
            <label>Vehicle type</label>
            <select name="type" onchange="this.form.submit()">@foreach (array_keys(\App\Models\Vehicle::TYPES) as $t)<option @selected($type === $t)>{{ $t }}</option>@endforeach</select>
        </form>
        <div class="acts" style="justify-content:flex-start"><button type="button" class="btn" onclick="document.getElementById('newRoute').showModal()">⊕ Add new route</button></div>
    </div>
    <div class="card"><h3>🚌 Stops and fares ({{ $route?->name ?? '—' }}, {{ $type }})</h3>
        @if ($stops->isEmpty())
            <p class="muted">This route has no stops yet.</p>
        @else
        <form method="POST" action="{{ route('company.fares.save') }}">@csrf @method('PUT')
            <input type="hidden" name="bus_route_id" value="{{ $route->id }}"><input type="hidden" name="vehicle_type" value="{{ $type }}">
            <div class="wrap"><table><tr><th>Stop / destination</th><th>Fare (₱)</th></tr>
            @foreach ($stops as $s)
                <tr><td>{{ $s->name }}{{ $s->sort === 0 ? ' (origin)' : '' }}</td>
                <td>@if ($s->sort === 0) – @else<div class="fare"><input type="number" step="0.01" min="0" name="fares[{{ $s->id }}]" value="{{ $fares[$s->id] ?? '' }}" placeholder="fare"> ₱</div>@endif</td></tr>
            @endforeach
            </table></div>
            <div class="acts" style="justify-content:flex-start"><button class="btn">💾 Save fares</button></div>
        </form>
        @endif
    </div>
</div>
<dialog id="newRoute"><h3>🧭 Add new route</h3>
    <form method="POST" action="{{ route('company.routes.store') }}">@csrf
        <label>Origin</label><input name="origin" value="Surigao City" required>
        <label>Destination</label><input name="destination" required>
        <label>Distance (km)</label><input type="number" name="distance_km" min="1" required>
        <label>Stops in between (comma separated, in order)</label><input name="stops" placeholder="Placer, Cantilan">
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Add route</button></div>
    </form></dialog>
@endsection
