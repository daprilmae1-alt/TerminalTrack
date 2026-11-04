@extends('layouts.portal')
@section('title', 'Standby & Boarding')
@section('content')
<x-tt.hero title="Standby & Boarding" text="Manage the standby list and boarding schedule for your routes."/>
<div class="lay" style="grid-template-columns:1fr minmax(260px,340px)">
    <div class="card">
        <h3>🧍 Standby & Boarding <button type="button" class="btn o s" onclick="document.getElementById('newTrip').showModal()">+ Schedule trip</button></h3>
        @if ($route)
        <form method="GET" action="{{ route('company.standby.index') }}" style="margin-bottom:10px">
            <select name="route" onchange="this.form.submit()">@foreach ($routes as $r)<option value="{{ $r->id }}" @selected($r->id === $route->id)>Loading queue – {{ $r->name }}</option>@endforeach</select>
        </form>
        <div class="wrap"><table><tr><th>#</th><th>Unit</th><th>Driver / Conductor</th><th>Seats filled</th><th>Status</th><th></th></tr>
        @forelse ($queue as $i => $t)
            @php
                $act = $t->vehicle?->assignments->where('status', 'Active');
                $driver = $act?->first(fn ($a) => $a->personnel->role === 'Driver')?->personnel->name ?? '—';
                $cond = $act?->first(fn ($a) => $a->personnel->role === 'Conductor')?->personnel->name ?? '—';
            @endphp
            <tr><td>{{ $i + 1 }}</td><td>{{ $t->unitName() }}<br><small class="muted">{{ $t->trip_no }} · {{ $t->departure_at->format('g:i A') }}</small></td>
                <td>{{ $driver }} / {{ $cond }}</td><td>{{ $t->filled }} / {{ $t->vehicle?->seats ?? '—' }}</td><td><x-tt.pill :s="$t->boarding_status"/></td>
                <td>@if (isset($flow[$t->boarding_status]))
                    <form method="POST" action="{{ route('company.standby.advance', $t) }}">@csrf @method('PATCH')<button class="btn o s">{{ $flow[$t->boarding_status][0] }}</button></form>@endif</td></tr>
        @empty <tr><td colspan="6" class="muted">Every unit on this route has departed.</td></tr> @endforelse
        </table></div>
        <small class="muted">Queue position follows the time a unit is marked standby.</small>
        @else
            <p class="muted">No trips scheduled for today. Use “Schedule trip” to add one.</p>
        @endif
    </div>
    <div class="card"><h3>🎫 Scan e-ticket</h3>
        <form method="POST" action="{{ route('company.standby.scan') }}">@csrf
            <label>Ticket code (QR):</label>
            <input name="code" placeholder="[Scan or type code] e.g. TBK-0012" autocomplete="off" required>
            <div class="acts" style="justify-content:flex-start"><button class="btn">Mark as boarded</button></div>
        </form>
        <p class="muted" style="font-size:12px">Last scan: {{ session('scan', '—') }}</p>
        <button type="button" class="btn o" onclick="document.getElementById('manifest').showModal()" @disabled(! $route)>View passenger manifest</button>
    </div>
</div>

<dialog id="manifest" style="width:min(640px,94vw)"><h3>🧾 Passenger manifest — {{ $route?->name }} (today)</h3>
    <div class="wrap"><table><tr><th>Trip</th><th>Passenger</th><th>Seat</th><th>Ticket</th><th>Boarded</th></tr>
    @forelse ($manifest as $b)
        <tr><td>{{ $b->trip->trip_no }}</td><td>{{ $b->user->name }}</td><td>{{ $b->seat_no }}</td><td>{{ $b->code }}</td>
        <td>{!! $b->boarded_at ? '<span class="pill ok">'.$b->boarded_at->format('g:i A').'</span>' : '<span class="muted">—</span>' !!}</td></tr>
    @empty <tr><td colspan="5" class="muted">No passengers booked yet.</td></tr> @endforelse
    </table></div>
    <div class="acts"><button type="button" class="btn" onclick="this.closest('dialog').close()">Close</button></div></dialog>

<dialog id="newTrip"><h3>🚌 Schedule trip</h3>
    <form method="POST" action="{{ route('company.standby.trips.store') }}">@csrf
        <label>Route</label><select name="bus_route_id" required>@foreach ($allRoutes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select>
        <label>Vehicle</label><select name="vehicle_id" required>@foreach ($vehicles as $v)<option value="{{ $v->id }}">{{ $v->name }} ({{ $v->type }}, {{ $v->seats }} seats)</option>@endforeach</select>
        <label>Departure</label><input type="datetime-local" name="departure_at" required>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Schedule</button></div>
    </form></dialog>
@endsection
