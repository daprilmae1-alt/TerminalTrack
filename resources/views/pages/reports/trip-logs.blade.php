@extends('layouts.app')

@section('title', 'Trip Logs')

@section('content')
    <x-page-banner title="Trip Logs" subtitle="View and manage all trip logs and schedules." />

    <x-filter-bar>
        <div class="tt-field" style="flex: 2 1 260px">
            <label for="q">Search by Trip No. or Plate...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter trip no. or plate..." value="{{ request('q') }}">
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
            <label for="date">Date Range</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date range" value="{{ request('date') }}">
            </div>
        </div>
    </x-filter-bar>

    <x-card title="Trip Logs" icon="bi-clipboard-check">
        <x-slot:actions>
            <a href="{{ route('reports.trip-logs.export') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-download"></i> Export
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Trip No.</th><th>Route</th><th>Plate No.</th><th>Driver</th><th>Departure</th><th>Arrival</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $log['trip'] }}</td>
                            <td>{{ $log['route'] }}</td>
                            <td>{{ $log['plate'] }}</td>
                            <td>{{ $log['driver'] }}</td>
                            <td>{{ $log['departure'] }}</td>
                            <td>{{ $log['arrival'] }}</td>
                            <td><x-status-badge :status="$log['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No trip logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
