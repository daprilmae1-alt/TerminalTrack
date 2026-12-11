@extends('layouts.user')
@section('title', 'Complaints')

@section('content')
    <x-page-banner title="Complaints" subtitle="Share your concerns and help us serve you better." />

    <div class="pp-stats">
        <x-pp.stat label="Total Complaints" :value="$stats['total']"    icon="bi-chat-left-text"       color="blue" />
        <x-pp.stat label="In Progress"      :value="$stats['progress']" icon="bi-clock"                 color="purple" />
        <x-pp.stat label="Resolved"         :value="$stats['resolved']" icon="bi-check-circle"          color="green" />
        <x-pp.stat label="Overdue (7+ days)":value="$stats['overdue']"  icon="bi-exclamation-triangle"  color="red" />
    </div>

    <x-card title="Recent Complaints" icon="bi-chat-left-text">
        <x-slot:actions><a href="{{ route('user.complaints.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Submit Complaint</a></x-slot:actions>
        <div class="tt-table-wrap"><table class="tt-table">
            <thead><tr><th>Complaint ID</th><th>Subject</th><th>Category</th><th>Date Submitted</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($complaints as $c)
                <tr>
                    <td>{{ $c->complaint_no }}</td><td>{{ $c->subject }}</td><td>{{ $c->category ?? '—' }}</td>
                    <td>{{ $c->created_at->format('M j, Y h:i A') }}</td>
                    <td><x-status-badge :status="$c->status === 'pending' ? 'In Progress' : ucfirst($c->status)" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="tt-empty">You have not submitted any complaints.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </x-card>

    <div class="pp-grid pp-grid--even">
        <x-card title="Complaints by Category" icon="bi-pie-chart"><x-pp.donut :data="$byCategory" label="Total Complaints" /></x-card>
        <x-card title="Quick Actions" icon="bi-link-45deg">
            <x-pp.quick :items="[
                ['Submit Complaint', route('user.complaints.create'), 'bi-briefcase', 'blue'],
                ['My Bookings',      route('user.bookings.index'),    'bi-ticket-perforated', 'green'],
                ['Announcements',    route('user.announcements'),     'bi-megaphone', 'purple'],
                ['Lost & Found',     route('user.lost-found.index'),  'bi-briefcase', 'red'],
            ]" />
        </x-card>
    </div>
@endsection
