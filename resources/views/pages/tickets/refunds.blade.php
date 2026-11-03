@extends('layouts.app')

@section('title', 'Cancellations / Refunds')

@section('content')
    <x-page-banner title="Cancellations/Refunds" subtitle="Process ticket cancellations and refunds." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search ticket no. or passenger name...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter ticket no. or name..." value="{{ request('q') }}">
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

    <x-card title="Cancellations / Refunds" icon="bi-ticket-perforated">
        <x-slot:actions>
            <a href="{{ route('tickets.refunds.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> Process Refund
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Ticket No.</th><th>Passenger Name</th><th>Route</th><th>Cancellation Date</th><th>Refund Amount</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($refunds as $r)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $r['ticket'] }}</td>
                            <td>{{ $r['passenger'] }}</td>
                            <td>{{ $r['route'] }}</td>
                            <td>{{ $r['date'] }}</td>
                            <td>₱{{ number_format($r['amount'], 2) }}</td>
                            <td><x-status-badge :status="$r['status']" /></td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No cancellations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
