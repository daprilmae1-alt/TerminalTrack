@extends('layouts.app')

@section('title', 'Queue Activity')

@section('content')
    <x-page-banner title="Queue Activity" subtitle="Monitor and manage the current queue of passengers at the terminal." image="terminal.jpg" />

    <x-filter-bar button="Refresh" icon="bi-arrow-repeat">
        <div class="tt-field">
            <label for="date">Date Range</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date range" value="{{ request('date') }}">
            </div>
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
    </x-filter-bar>

    <x-card title="Activities" icon="bi-megaphone">
        <x-slot:actions>
            <a href="{{ route('reports.queue-activity.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> New Activity
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Route</th><th>Activity</th><th>Time</th><th>Passengers</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($activities as $a)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $a['plate'] }}</td>
                            <td>{{ $a['route'] }}</td>
                            <td>{{ $a['event'] }}</td>
                            <td>{{ $a['time'] }}</td>
                            <td>{{ $a['passengers'] }}</td>
                            <td><x-status-badge :status="$a['status']" /></td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No queue activity.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pager :from="1" :to="count($activities)" :total="count($activities)" label="records" />
    </x-card>
@endsection
