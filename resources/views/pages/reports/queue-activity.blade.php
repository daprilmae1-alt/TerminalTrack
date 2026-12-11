@extends('layouts.app')

@section('title', 'Queue Activity')

@section('content')
    <x-page-banner title="Queue Activity" subtitle="Monitor bus queue activity records." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Plate No.</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Search plate number..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="route">Route</label>
            <select id="route" name="route" class="tt-select">
                <option value="">All Routes</option>
                @foreach (collect($activities)->pluck('route')->unique() as $route)
                    <option @selected(request('route') === $route)>{{ $route }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                @foreach (['Waiting', 'Boarding', 'Departed', 'Cancelled'] as $status)
                    <option @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
    </x-filter-bar>

    @if (session('success'))
        <div class="ql-success">{{ session('success') }}</div>
    @endif

    <x-card title="Queue Activity Records" icon="bi-megaphone">
        <div class="ql-wrap">
            <table class="ql-table">
                <thead>
                    <tr>
                        <th>Plate No.</th>
                        <th>Route</th>
                        <th>Activity</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Passengers</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $a)
                        <tr>
                            <td>{{ $a['plate_no'] }}</td>
                            <td>{{ $a['route'] }}</td>
                            <td>{{ $a['activity'] }}</td>
                            <td>{{ $a['date'] }}</td>
                            <td>{{ $a['time'] }}</td>
                            <td>{{ $a['passengers'] }} / {{ $a['capacity'] }}</td>
                            <td><span class="ql-badge ql-badge--{{ strtolower($a['status']) }}">{{ $a['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="ql-empty">No queue activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection