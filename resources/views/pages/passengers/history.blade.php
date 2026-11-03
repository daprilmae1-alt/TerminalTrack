@extends('layouts.app')

@section('title', 'Booking History')

@section('content')
    <x-page-banner title="Passengers" subtitle="View and manage passenger booking history." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search ticket no. or passenger name...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter ticket no. or name..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="route">Route</label>
            <select id="route" name="route" class="tt-select">
                <option value="">All Routes</option>
                @foreach ($routes as $route)
                    <option @selected(request('route') === $route)>{{ $route }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                @foreach ($statuses as $status)
                    <option @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="date">Date Range</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date range" value="{{ request('date') }}">
            </div>
        </div>
    </x-filter-bar>

    <x-card title="Booking History" icon="bi-calendar3">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Ticket No.</th><th>Passenger Name</th><th>Route</th><th>Departure</th><th>Seat No.</th><th>Status</th><th>Booking Date</th></tr>
                </thead>
                <tbody>
                    @forelse ($history as $h)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $h['ticket'] }}</td>
                            <td>{{ $h['passenger'] }}</td>
                            <td>{{ $h['route'] }}</td>
                            <td>{{ $h['departure'] }}</td>
                            <td>{{ $h['seat'] }}</td>
                            <td><x-status-badge :status="$h['status']" /></td>
                            <td>{{ $h['date'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No bookings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
