@extends('layouts.app')

@section('title', 'Complaints')

@section('content')
    <x-page-banner title="Passengers" subtitle="Manage passenger complaints and feedback." />

    <x-filter-bar>
        <div class="tt-field">
            <label for="q">Search complaint no. or passenger name...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter complaint no. or passenger name..." value="{{ request('q') }}">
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

    <x-card title="Complaints" icon="bi-chat-left">
        <x-slot:actions>
            <a href="{{ route('passengers.complaints.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> New Complaint
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Complaint No.</th><th>Passenger Name</th><th>Subject</th><th>Date Filed</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $c)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $c['no'] }}</td>
                            <td>{{ $c['passenger'] }}</td>
                            <td>{{ $c['subject'] }}</td>
                            <td>{{ $c['date'] }}</td>
                            <td><x-status-badge :status="$c['status']" /></td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No complaints found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
