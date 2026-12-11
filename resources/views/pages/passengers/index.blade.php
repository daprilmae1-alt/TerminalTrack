@extends('layouts.app')

@section('title', 'Passengers')

@section('content')
    <x-page-banner title="Passengers" subtitle="Manage passenger records and information." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search passenger name or mobile no.</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter name or mobile number..." value="{{ request('q') }}">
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

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    <x-card title="Passengers" icon="bi-people">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Passenger Name</th><th>Contact No.</th><th>Email</th><th>Route</th><th>Last Trip</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($passengers as $p)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $p['name'] }}</td>
                            <td>{{ $p['contact'] }}</td>
                            <td>{{ $p['email'] }}</td>
                            <td>{{ $p['route'] }}</td>
                            <td>{{ $p['last_trip'] }}</td>
                            <td><x-status-badge :status="$p['status']" /></td>
                            <td><x-row-actions :view="route('passengers.show', $p['id'])" :edit="false" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No passengers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection