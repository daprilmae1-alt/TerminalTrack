@extends('layouts.portal')
@section('title', 'Dashboard')
@section('content')
<x-tt.hero :title="'Welcome back, '.explode(' ', auth()->user()->name)[0].'!'" text="Here's what's happening at the terminal today. Plan your trip, check your bookings, and stay updated."/>
<div class="grid g4">
    <x-tt.stat icon="🚌" color="in" label="Total Trips Today" :value="$tripsToday" note="↑ 2 more than yesterday"/>
    <x-tt.stat icon="🎫" color="ok" label="Total Bookings" :value="$totalBookings" note="↑ 15% than last week"/>
    <x-tt.stat icon="📍" color="pu" label="Active Routes" :value="$activeRoutes" note="— No change this week"/>
    <x-tt.stat icon="⚠️" color="er" label="Pending Complaints" :value="$pendingComplaints" note="↓ 1 less than yesterday"/>
</div>
<div class="grid g2">
    <div class="card"><h3>🚌 Upcoming Trips <a href="{{ route('user.trips.index') }}" style="font-size:11px;color:var(--pri)">View All Trips →</a></h3>
        <div class="wrap"><table><tr><th>Time</th><th>Route</th><th>Bus No.</th><th>Status</th></tr>
        @forelse ($upcoming as $t)
            <tr><td>{{ $t->departure_at->format('h:i A') }}</td><td>{{ $t->route->name }}</td><td>{{ $t->bus_no }}</td><td><x-tt.pill :s="$t->status"/></td></tr>
        @empty <tr><td colspan="4">No upcoming trips.</td></tr> @endforelse
        </table></div></div>
    <div class="card"><h3>📊 Terminal Overview</h3><small style="color:var(--mut)">Daily Bookings</small>
        <svg viewBox="0 0 420 150" width="100%">
            <polyline points="{{ $chart['points'] }}" fill="none" stroke="#0a7cff" stroke-width="2"/>
            @foreach ($chart['xy'] as $i => $p)
                <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4" fill="#0a7cff"/>
                <text x="{{ $p[0] }}" y="{{ $p[1] - 8 }}" font-size="10" text-anchor="middle" fill="currentColor">{{ $chart['counts'][$i] }}</text>
                <text x="{{ $p[0] }}" y="145" font-size="10" text-anchor="middle" fill="currentColor">{{ $chart['labels'][$i] }}</text>
            @endforeach
        </svg></div>
</div>
<div class="grid g2">
    <div class="card"><h3>🎫 Recent Bookings <a href="{{ route('user.bookings.index') }}" style="font-size:11px;color:var(--pri)">View All →</a></h3>
        @foreach ($recent as $b)
            <div class="row"><span>👤 <b>{{ $b->user->name }}</b></span><span style="color:var(--mut)">{{ $b->trip->route->name }}</span>
            <span style="color:var(--mut)">{{ $b->trip->departure_at->format('M j, Y - h:i A') }}</span><x-tt.pill :s="$b->status"/></div>
        @endforeach</div>
    <x-tt.qa :items="[['🚌','Book a Trip',route('user.bookings.index')],['📍','View Routes',route('user.bus-routes.index')],['📅','My Bookings',route('user.bookings.index')],['💬','File a Complaint',route('user.complaints.index')]]"/>
</div>
@endsection
