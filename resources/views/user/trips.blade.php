@extends('layouts.portal')
@section('title', 'Trips')
@section('content')
<x-tt.hero title="Trips Dashboard" text="Manage and track all bus trips from departure to arrival. View schedules, status, and real-time updates."/>
<div class="grid g4">
    <x-tt.stat icon="🚌" color="in" label="Total Trips Today" :value="$total"/>
    <x-tt.stat icon="✔️" color="ok" label="Completed Trips" :value="$completed"/>
    <x-tt.stat icon="🕒" color="pu" label="Ongoing Trips" :value="$ongoing"/>
    <x-tt.stat icon="⚠️" color="er" label="Delayed Trips" :value="$delayed"/>
</div>
<div class="grid g2">
    <div class="card"><h3>🚌 Today's Trips</h3><div class="wrap"><table>
        <tr><th>Trip No.</th><th>Route</th><th>Departure</th><th>Arrival</th><th>Status</th></tr>
        @foreach ($trips as $t)
            <tr><td>{{ $t->trip_no }}</td><td>{{ $t->route->name }}</td><td>{{ $t->departure_at->format('h:i A') }}</td><td>{{ $t->arrival_at->format('h:i A') }}</td><td><x-tt.pill :s="$t->status"/></td></tr>
        @endforeach</table></div></div>
    <div class="card"><h3>📍 Trip Status Overview</h3><x-tt.donut :items="$statusChart" label="Total Trips"/></div>
</div>
<div class="grid g2">
    <div class="card"><h3>🚌 Recent Trips</h3>
        @foreach ($trips->take(5) as $t)
            <div class="row"><span>👤 <b>{{ $t->route->name }}</b><small>{{ $t->trip_no }} • {{ $t->departure_at->format('M j, Y - h:i A') }}</small></span><x-tt.pill :s="$t->status"/></div>
        @endforeach</div>
    <x-tt.qa :items="[['🎫','View All Trips',route('user.trips.index')],['➕','Book a Seat',route('user.bookings.index')],['🔄','Refresh Status',route('user.trips.index')],['📅','View Routes',route('user.bus-routes.index')]]"/>
</div>
@endsection
