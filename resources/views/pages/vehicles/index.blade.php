@extends('layouts.app')

@section('title', 'Vehicle List')

@section('content')
    <x-page-banner title="Vehicle List" subtitle="View all registered vehicles." />

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Plate Number</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter plate number" value="{{ request('q') }}">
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

    <x-card title="Vehicles" icon="bi-bus-front">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Type</th><th>Model</th><th>Capacity</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($vehicles as $v)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $v['plate'] }}</td>
                            <td>{{ $v['type'] }}</td>
                            <td>{{ $v['model'] }}</td>
                            <td>{{ $v['capacity'] }}</td>
                            <td><x-status-badge :status="$v['status']" /></td>
                            <td>
                                <a href="{{ route('vehicles.show', $v['id']) }}" class="tt-btn tt-btn--primary tt-btn--sm" title="View">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No vehicles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection