@extends('layouts.user')
@section('title', 'Trips')

@section('content')
    <x-page-banner title="Trips Dashboard" subtitle="View bus trips from departure to arrival. Check schedules and status." />

    <div class="pp-stats">
        <x-pp.stat label="Total Trips Today" :value="$stats['total']"     icon="bi-bus-front"           color="blue" />
        <x-pp.stat label="Departed"          :value="$stats['completed']" icon="bi-check-circle"        color="green" />
        <x-pp.stat label="Ongoing Trips"     :value="$stats['ongoing']"   icon="bi-clock"               color="purple" />
        <x-pp.stat label="Delayed Trips"     :value="$stats['delayed']"   icon="bi-exclamation-triangle" color="red" />
    </div>

    <div class="pp-grid">
        <x-card title="Today's Trips" icon="bi-bus-front">
            <div class="tt-table-wrap"><table class="tt-table">
                <thead><tr><th>Bus</th><th>Route</th><th>Departure</th><th>Fare</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($trips as $t)
                    <tr>
                        <td>{{ $t->vehicle?->plate_no ?? '—' }}</td>
                        <td>{{ $t->route }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->departure_time)->format('h:i A') }}</td>
                        <td>₱{{ number_format($t->fare, 2) }}</td>
                        <td><x-status-badge :status="ucwords(str_replace('_', ' ', $t->status))" /></td>
                        <td>@if (! in_array($t->status, ['departed', 'cancelled']))<a href="{{ route('user.bookings.create', ['trip' => $t->id]) }}">Book →</a>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tt-empty">No trips scheduled today.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </x-card>

        <x-card title="Trip Status Overview" icon="bi-pie-chart">
            <x-pp.donut :data="$trips->groupBy('status')->map->count()" label="Total Trips" />
        </x-card>
    </div>

    <div class="pp-grid">
        <x-card title="Recent Trips" icon="bi-bus-front">
            <ul class="pp-list">
                @forelse ($recent as $t)
                    <li>
                        <div>{{ $t->route }}<small>{{ $t->vehicle?->plate_no }} · {{ $t->trip_date->format('M j, Y') }} · {{ \Carbon\Carbon::parse($t->departure_time)->format('h:i A') }}</small></div>
                        <x-status-badge :status="ucwords(str_replace('_', ' ', $t->status))" />
                    </li>
                @empty
                    <li>No trips yet.</li>
                @endforelse
            </ul>
        </x-card>

        <x-card title="Quick Actions" icon="bi-link-45deg">
            <x-pp.quick :items="[
                ['Book a Trip',   route('user.bookings.create'), 'bi-ticket-perforated', 'blue'],
                ['View Routes',   route('user.routes'),          'bi-geo-alt',           'green'],
                ['My Bookings',   route('user.bookings.index'),  'bi-calendar-check',    'purple'],
                ['Announcements', route('user.announcements'),   'bi-megaphone',         'red'],
            ]" />
        </x-card>
    </div>
@endsection
