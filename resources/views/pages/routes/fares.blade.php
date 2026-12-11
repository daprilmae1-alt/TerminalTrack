@extends('layouts.app')

@section('title', 'Fare Management')

@section('content')
    <x-page-banner title="Fare Management" subtitle="Manage fare rates for routes and vehicle types." image="coins.jpg" />

    <x-filter-bar>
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
            <label for="type">Vehicle Type</label>
            <select id="type" name="type" class="tt-select">
                <option value="">All Types</option>
                @foreach ($types as $type)
                    <option @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
    </x-filter-bar>

    <x-card title="Fare Management" icon="bi-coin">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Route</th><th>Vehicle Type</th><th>Base Fare</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($fares as $fare)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $fare['route'] }}</td>
                            <td>{{ $fare['vehicle_type'] }}</td>
                            <td>₱{{ number_format($fare['base_fare'], 2) }}</td>
                            <td><x-status-badge :status="$fare['status']" /></td>
                            <td><x-row-actions :view="route('routes.fares.show', $fare['id'])" :edit="false" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No fares found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection