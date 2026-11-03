@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    <x-page-banner title="Payments" subtitle="View and manage payment records." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search ticket no. / passenger name...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter ticket no. or name..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="method">Payment Method</label>
            <select id="method" name="method" class="tt-select">
                <option value="">All Methods</option>
                @foreach ($methods as $method)
                    <option @selected(request('method') === $method)>{{ $method }}</option>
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

    <x-card title="Payments" icon="bi-credit-card-2-front">
        <x-slot:actions>
            <a href="{{ route('tickets.payments.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> New Payment
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Payment ID</th><th>Ticket No.</th><th>Passenger Name</th><th>Method</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $p['id'] }}</td>
                            <td>{{ $p['ticket'] }}</td>
                            <td>{{ $p['passenger'] }}</td>
                            <td>{{ $p['method'] }}</td>
                            <td>₱{{ number_format($p['amount'], 2) }}</td>
                            <td><x-status-badge :status="$p['status']" /></td>
                            <td>{{ $p['date'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
