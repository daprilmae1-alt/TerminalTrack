@extends('layouts.app')

@section('title', 'Lost & Found')

@section('content')
    <x-page-banner title="Passengers" subtitle="Lost & Found." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search item or passenger name...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter item or passenger name..." value="{{ request('q') }}">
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

    <x-card title="Lost & Found" icon="bi-briefcase">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Reference No.</th><th>Item</th><th>Passenger Name</th><th>Date Reported</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $item['ref'] }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['passenger'] }}</td>
                            <td>{{ $item['date'] }}</td>
                            <td><x-status-badge :status="$item['status']" /></td>
                            <td><x-row-actions :view="route('passengers.lost-found.show', $item['ref'])" :edit="false" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No items reported.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection