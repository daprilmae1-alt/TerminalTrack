@extends('layouts.app')

@section('title', 'Boarding & Manifest')

@section('content')
    <x-page-banner title="Boarding & Manifest" subtitle="View and manage boarding manifests for each trip." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search ticket no. / passenger name...</label>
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
            <label for="date">Date</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date" value="{{ request('date') }}" data-datepicker>
            </div>
        </div>
    </x-filter-bar>

    <x-card title="Boarding & Manifest" icon="bi-clipboard-check">
        <x-slot:actions>
            {{-- Print the table only; the sidebar/topbar are hidden via the print rules in terminaltrack.css --}}
            <a href="{{ route('tickets.manifest.print') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-printer"></i> Print Manifest
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Ticket No.</th><th>Passenger Name</th><th>Route</th><th>Departure</th><th>Seat No.</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($manifest as $m)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $m['ticket'] }}</td>
                            <td>{{ $m['passenger'] }}</td>
                            <td>{{ $m['route'] }}</td>
                            <td>{{ $m['departure'] }}</td>
                            <td>{{ $m['seat'] }}</td>
                            <td><x-status-badge :status="$m['status']" /></td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No passengers on the manifest.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
