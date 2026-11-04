@extends('layouts.portal')
@section('title', 'Sales & Fees')
@section('content')
<x-tt.hero title="Sales & Fees" text="Track daily sales, manage fees, and view revenue reports for your terminal operations."/>
<div class="grid g4">
    <x-tt.stat icon="💵" color="in" label="Total Sales Today" :value="'₱'.number_format($sales)" :note="$salesNote"/>
    <x-tt.stat icon="🎫" color="in" label="Tickets Sold" :value="$tickets" :note="$ticketsNote"/>
    <x-tt.stat icon="🧾" color="in" label="Total Fees" :value="'₱'.number_format($fees)" :note="$feesNote"/>
    <x-tt.stat icon="💼" color="in" label="Net Revenue" :value="'₱'.number_format($net)" :note="$netNote"/>
</div>
<div class="lay" style="grid-template-columns:1fr minmax(260px,320px)">
    <div class="card"><h3>📋 Recent Transactions</h3>
        <div class="wrap"><table><tr><th>Date & Time</th><th>Route</th><th>Vehicle</th><th>Type</th><th>Amount</th><th>Status</th></tr>
        @forelse ($transactions as $t)
            <tr><td>{{ $t->occurred_at->format('M j, Y h:i A') }}</td><td>{{ $t->route?->name ?? '—' }}</td><td>{{ $t->vehicle?->name ?? '—' }}</td><td>{{ $t->type }}</td>
            <td>₱{{ number_format($t->amount, 2) }}</td><td><x-tt.pill :s="$t->status"/></td></tr>
        @empty <tr><td colspan="6" class="muted">No transactions yet.</td></tr> @endforelse
        </table></div>
        <small class="muted">Passenger bookings with a set fare are added here automatically. Fees stay “Pending” (owed) until the terminal marks them paid.</small></div>
    <div class="card"><h3>➕ Add Record</h3>
        <form method="POST" action="{{ route('company.sales.store') }}">@csrf
            <label>Date & Time</label><input type="datetime-local" name="occurred_at" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" required>
            <label>Route</label><select name="bus_route_id" required><option value="">Select route</option>@foreach ($routes as $r)<option value="{{ $r->id }}" @selected(old('bus_route_id') == $r->id)>{{ $r->name }}</option>@endforeach</select>
            <label>Vehicle</label><select name="vehicle_id" required><option value="">Select vehicle</option>@foreach ($vehicles as $v)<option value="{{ $v->id }}" @selected(old('vehicle_id') == $v->id)>{{ $v->name }}</option>@endforeach</select>
            <label>Type</label><select name="type"><option @selected(old('type') === 'Ticket Sales')>Ticket Sales</option><option @selected(old('type') === 'Fees')>Fees</option></select>
            <label>Amount</label><input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" placeholder="₱ Enter amount" required>
            <div class="acts" style="justify-content:flex-start"><button class="btn" style="width:100%">💾 Save Record</button></div>
        </form></div>
</div>
@endsection
