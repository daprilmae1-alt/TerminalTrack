@extends('layouts.app')

@section('title', 'Ticket Sales')

@section('content')
    <x-page-banner title="Ticket Sales" subtitle="View total ticket sales and track revenue." />

    <x-filter-bar>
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
            <label for="method">Payment Method</label>
            <select id="method" name="method" class="tt-select">
                <option value="">All Methods</option>
                @foreach ($methods as $method)
                    <option @selected(request('method') === $method)>{{ $method }}</option>
                @endforeach
            </select>
        </div>
    </x-filter-bar>

    <div class="tt-stats" style="grid-template-columns: repeat(4, 1fr)">
        @foreach ($summary as $s)
            <div class="tt-stat" style="padding: 8px 12px">
                <div>
                    <div class="tt-stat__label" style="font-weight:400">{{ $s['label'] }}</div>
                    <div class="tt-stat__value fg-{{ $s['color'] }}" style="font-size:16px">
                        <i class="bi {{ $s['icon'] }}" style="font-size:16px"></i> {{ $s['value'] }}
                    </div>
                    <div class="tt-stat__sub"><i class="bi bi-arrow-up"></i> 12% vs. last month</div>
                </div>
            </div>
        @endforeach
    </div>

    <x-card title="Ticket Sales" icon="bi-ticket-perforated">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Ticket No.</th><th>Route</th><th>Passenger</th><th>Amount</th><th>Method</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $sale['ticket'] }}</td>
                            <td>{{ $sale['route'] }}</td>
                            <td>{{ $sale['passenger'] }}</td>
                            <td>₱{{ number_format($sale['amount'], 2) }}</td>
                            <td>{{ $sale['method'] }}</td>
                            <td>{{ $sale['date'] }}</td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No sales found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
