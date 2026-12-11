@extends('layouts.app')

@section('title', 'Booking')

@section('content')
    <x-page-banner title="Booking" subtitle="View ticket bookings." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search passenger name / ticket no.</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter name or ticket number..." value="{{ request('q') }}">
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
            <label for="date">Date</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date" value="{{ request('date') }}" data-datepicker>
            </div>
        </div>
    </x-filter-bar>

    <x-card title="Booking" icon="bi-ticket-perforated">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Booking ID</th><th>Passenger Name</th><th>Route</th><th>Departure</th><th>Seat No.</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $b['id'] }}</td>
                            <td>{{ $b['passenger'] }}</td>
                            <td>{{ $b['route'] }}</td>
                            <td>{{ $b['departure'] }}</td>
                            <td>{{ $b['seat'] }}</td>
                            <td><x-status-badge :status="$b['status']" /></td>
                            <td>
                                <a href="{{ route('tickets.bookings.show', $b['pk'] ?? $loop->iteration) }}" class="tt-btn tt-btn--primary tt-btn--sm" title="View">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No bookings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection