@extends('layouts.app')

@section('title', 'Finance')

@section('content')
    <x-page-banner title="Finance" subtitle="Manage terminal fees, view transactions, and generate reports." image="coins.jpg" />

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search fee name or reference no.</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter fee name or reference number..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="type">Type</label>
            <select id="type" name="type" class="tt-select">
                <option value="">All Types</option>
                @foreach ($types as $type)
                    <option @selected(request('type') === $type)>{{ $type }}</option>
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

    <x-card title="Terminal Fees" icon="bi-credit-card-2-front">
        <x-slot:actions>
            <a href="{{ route('finance.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> Add Terminal Fee
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Fee Name</th><th>Fee Type</th><th>Amount</th><th>Effective Date</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($fees as $fee)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $fee['name'] }}</td>
                            <td>{{ $fee['type'] }}</td>
                            <td>₱{{ number_format($fee['amount'], 2) }}</td>
                            <td>{{ $fee['effective'] }}</td>
                            <td><x-status-badge :status="$fee['status']" /></td>
                            <td><x-row-actions :edit="route('finance.edit', $fee['id'])" :view="false" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No terminal fees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection