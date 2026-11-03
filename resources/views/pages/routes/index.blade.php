@extends('layouts.app')

@section('title', 'Route Management')

@section('content')
    <x-page-banner title="Routes" subtitle="Manage and view all bus routes." />

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    <x-filter-bar>
        <div class="tt-field" style="flex: 2 1 300px">
            <label for="q">Route Name</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Search route name..." value="{{ request('q') }}">
        </div>
        <div class="tt-field" style="flex: 2 1 300px">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                <option @selected(request('status') === 'Active')>Active</option>
                <option @selected(request('status') === 'Inactive')>Inactive</option>
            </select>
        </div>
    </x-filter-bar>

    <x-card title="Routes" icon="bi-signpost-split">
        <x-slot:actions>
            <a href="{{ route('routes.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Add Route</a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Route Name</th><th>Origin</th><th>Destination</th><th>Distance</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($routes as $route)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $route['name'] }}</td>
                            <td>{{ $route['origin'] }}</td>
                            <td>{{ $route['destination'] }}</td>
                            <td>{{ $route['distance'] }}</td>
                            <td><x-status-badge :status="$route['status']" /></td>
                            <td><x-row-actions :view="false" :edit="route('routes.edit', $route['id'] ?? $loop->iteration)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No routes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection