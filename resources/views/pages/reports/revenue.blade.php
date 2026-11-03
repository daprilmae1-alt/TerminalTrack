@extends('layouts.app')

@section('title', 'Revenue')

@section('content')
    <x-page-banner title="Revenue" subtitle="Track terminal and ticketing revenue performance." />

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

    <x-card title="Revenue" icon="bi-credit-card-2-front">
        <x-slot:actions>
            <a href="{{ route('reports.revenue.export') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-download"></i> Export
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Ticket No.</th><th>Route</th><th>Passenger Name</th><th>Amount</th><th>Method</th><th>Date</th></tr>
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
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No revenue records found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align:right; font-weight:600; padding:12px 10px">Total</td>
                        <td colspan="3" style="font-weight:700; padding:12px 10px">₱{{ number_format(collect($sales)->sum('amount'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
@endsection
