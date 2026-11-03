@extends('layouts.app')

@section('title', 'Stops / Terminals')

@section('content')
    <x-page-banner title="Stops/Terminals" subtitle="Manage bus stops and terminals." image="terminal.jpg" />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Terminal Name</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Search terminal name..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="location">Location</label>
            <select id="location" name="location" class="tt-select">
                <option value="">All Locations</option>
                @foreach ($locations as $location)
                    <option @selected(request('location') === $location)>{{ $location }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                <option @selected(request('status') === 'Active')>Active</option>
                <option @selected(request('status') === 'Inactive')>Inactive</option>
            </select>
        </div>
    </x-filter-bar>

    @if (session('success'))
        <div class="tt-alert">{{ session('success') }}</div>
    @endif

    <x-card title="Stops/Terminals" icon="bi-geo-alt">
        {{-- Button goes in the card header (top-right), like before --}}
        <x-slot:actions>
            <a href="{{ route('routes.stops.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> Add Terminal
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Terminal Name</th><th>Location</th><th>Capacity</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($terminals as $t)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $t['name'] }}</td>
                            <td>{{ $t['location'] }}</td>
                            <td>{{ $t['capacity'] }}</td>
                            <td><x-status-badge :status="$t['status']" /></td>
                            <td><x-row-actions :view="false" :edit="route('routes.stops.edit', $stop['id'] ?? $loop->iteration)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No terminals found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection