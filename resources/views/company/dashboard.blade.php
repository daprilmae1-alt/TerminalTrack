@extends('layouts.portal')
@section('title', 'Dashboard')
@section('content')
<h1 class="pt">Dashboard</h1>
<div class="grid g4">
    <x-tt.stat icon="🚌" color="in" label="Units on standby" :value="$standby"/>
    <x-tt.stat icon="🧭" color="in" label="Trips today" :value="$tripsToday"/>
    <x-tt.stat icon="🎫" color="in" label="Tickets sold today" :value="$ticketsToday"/>
    <x-tt.stat icon="🗄️" color="in" label="Terminal fees owed" :value="'₱'.number_format($feesOwed)"/>
</div>
<div class="card"><h3>📅 Today's trips <a href="{{ route('company.standby.index') }}" style="font-size:11px;color:var(--pri)">Standby & Boarding →</a></h3>
    <div class="wrap"><table><tr><th>Trip</th><th>Route</th><th>Unit</th><th>Departure</th><th>Status</th></tr>
    @forelse ($trips as $t)
        <tr><td>{{ $t->trip_no }}</td><td>{{ $t->route->name }}</td><td>{{ $t->unitName() }}</td><td>{{ $t->departure_at->format('g:i A') }}</td><td><x-tt.pill :s="$t->boarding_status"/></td></tr>
    @empty
        <tr><td colspan="5" class="muted">No trips scheduled today. Schedule one from Standby & Boarding.</td></tr>
    @endforelse
    </table></div></div>
@endsection
