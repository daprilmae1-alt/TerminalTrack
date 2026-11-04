@extends('layouts.portal')
@section('title', 'Routes')
@section('content')
<x-tt.hero title="Routes Dashboard" text="Manage and view all available routes. Check route details, stops, and schedules."/>
<div class="grid g4">
    <x-tt.stat icon="🧭" color="pu" label="Total Routes" :value="$total"/>
    <x-tt.stat icon="📍" color="ok" label="Active Routes" :value="$active"/>
    <x-tt.stat icon="📌" color="in" label="Total Stops" :value="$stops"/>
    <x-tt.stat icon="⚠️" color="er" label="Inactive Routes" :value="$inactive"/>
</div>
<div class="grid g2">
    <div class="card"><h3>📌 All Routes</h3><div class="wrap"><table>
        <tr><th>Route Name</th><th>From</th><th>To</th><th>Distance</th><th>Status</th></tr>
        @foreach ($routes as $r)
            <tr><td>{{ $r->name }}</td><td>{{ $r->origin }}</td><td>{{ $r->destination }}</td><td>{{ number_format($r->distance_km) }} km</td><td><x-tt.pill :s="$r->status"/></td></tr>
        @endforeach</table></div></div>
    <div class="card"><h3>📊 Routes Overview <small style="color:var(--mut)">Bookings per route</small></h3>
        <div class="bars">
            @foreach ($routes->where('status', 'Active') as $r)
                <div><b style="color:var(--tx)">{{ $r->bookings_count }}</b><span style="height:{{ max(4, $r->bookings_count / $maxBookings * 120) }}px"></span>{{ $r->destination }}</div>
            @endforeach
        </div></div>
</div>
<div class="grid g2">
    <div class="card"><h3>📌 Route Details</h3><div class="wrap"><table>
        <tr><th>Route</th><th>Stops</th><th>Distance</th><th>Status</th></tr>
        @foreach ($routes as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->stops }} stops</td><td>{{ number_format($r->distance_km) }} km</td><td><x-tt.pill :s="$r->status"/></td></tr>@endforeach
    </table></div></div>
    <x-tt.qa :items="[['🧭','View All Trips',route('user.trips.index')],['🎫','Book a Trip',route('user.bookings.index')],['📢','Announcements',route('user.announcements.index')],['💬','File a Complaint',route('user.complaints.index')]]"/>
</div>
@endsection
