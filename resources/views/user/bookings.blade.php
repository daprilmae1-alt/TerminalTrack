@extends('layouts.portal')
@section('title', 'My Bookings')
@section('content')
<x-tt.hero title="My Bookings" text="View and manage your reservations. Check status, modify, or cancel your bookings."/>
<div class="grid g4">
    <x-tt.stat icon="🎫" color="in" label="Total Bookings" :value="$bookings->count()"/>
    <x-tt.stat icon="✔️" color="ok" label="Completed Trips" :value="$by['Completed'] ?? 0"/>
    <x-tt.stat icon="🕒" color="pu" label="Upcoming Trips" :value="$upcoming"/>
    <x-tt.stat icon="❌" color="er" label="Cancelled" :value="$by['Cancelled'] ?? 0"/>
</div>
<div class="card" style="margin-bottom:14px"><h3>🎫 Recent Bookings <button class="btn" onclick="document.getElementById('book').showModal()">+ Book a Trip</button></h3>
    <div class="wrap"><table><tr><th>Booking ID</th><th>Route</th><th>Departure</th><th>Seat No.</th><th>Status</th><th>Actions</th></tr>
    @forelse ($bookings as $b)
        <tr><td>#{{ $b->code }}</td><td>{{ $b->trip->route->name }}</td><td>{{ $b->trip->departure_at->format('M j, Y h:i A') }}</td><td>{{ $b->seat_no }}</td><td><x-tt.pill :s="$b->status"/></td>
        <td>@if (!in_array($b->status, ['Completed', 'Cancelled']))
            <form method="POST" action="{{ route('user.bookings.cancel', $b) }}" onsubmit="return confirm('Cancel this booking?')">@csrf @method('PATCH')<button class="btn o s">Cancel</button></form>@endif</td></tr>
    @empty <tr><td colspan="6">No bookings yet.</td></tr> @endforelse
    </table></div></div>
<div class="grid g2">
    <div class="card"><h3>🎫 Booking Summary</h3><x-tt.donut :items="$by->all()" label="Total Bookings"/></div>
    <x-tt.qa :items="[['🚌','Book a Trip','#book'],['📍','View Routes',route('user.bus-routes.index')],['📅','View Trips',route('user.trips.index')],['💬','File a Complaint',route('user.complaints.index')]]"/>
</div>
<dialog id="book"><h3>🚌 Book a Trip</h3>
    <form method="POST" action="{{ route('user.bookings.store') }}">@csrf
        <label>Trip</label><select name="trip_id" required>
            @foreach ($trips as $t)<option value="{{ $t->id }}">{{ $t->route->name }} — {{ $t->departure_at->format('M j, h:i A') }} ({{ $t->trip_no }})</option>@endforeach</select>
        <label>Seat no. (e.g. 12A)</label><input name="seat_no" maxlength="3" required>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Book</button></div>
    </form></dialog>
@endsection
