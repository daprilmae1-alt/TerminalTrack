@extends('layouts.app')

@section('title', 'Trip Schedule')

@section('content')
    <x-page-banner title="Trip Schedule" subtitle="Manage and monitor all scheduled trips." image="bus-lake.jpg" />

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    <x-filter-bar>
        <div class="tt-field">
            <label for="date">Date</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date" value="{{ request('date') }}" data-datepicker>
            </div>
        </div>
        <div class="tt-field">
            <label for="route">Route</label>
            <select id="route" name="route" class="tt-select">
                <option value="">All Routes</option>
                @foreach ($routes as $route)
                    <option value="{{ $route }}" @selected(request('route') === $route)>{{ $route }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="type">Vehicle Type</label>
            <select id="type" name="type" class="tt-select">
                <option value="">All Types</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
    </x-filter-bar>

    <x-card title="Trip Schedule" icon="bi-calendar3">
        <x-slot:actions>
            <a href="{{ route('schedule.trips.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Add Trip</a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Departure Time</th><th>Route</th><th>Vehicle</th><th>Driver</th><th>Type</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($trips as $trip)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $trip['time'] }}</td>
                            <td>{{ $trip['route'] }}</td>
                            <td>{{ $trip['vehicle'] }}</td>
                            <td>{{ $trip['driver'] }}</td>
                            <td>{{ $trip['type'] }}</td>
                            <td><x-status-badge :status="$trip['status']" /></td>
                            <td><x-row-actions :edit="route('schedule.trips.edit', $trip['id'])" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No trips found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection