@extends('layouts.user')
@section('title', 'Dashboard')

@section('content')
    {{-- Banner (same bus-by-the-lake photo as the admin dashboard) --}}
    <section style="display:flex;flex-direction:column;justify-content:center;height:117px;margin-bottom:14px;padding:0 18px;border-radius:12px;color:#fff;background:#0a3f8f url('{{ asset('images/banner-bus.jpg') }}') right center/auto 100% no-repeat;">
        <h1 style="margin:0;font-size:22px;font-weight:700;letter-spacing:-.2px;">Welcome back, {{ auth()->user()->name }}!</h1>
        <p style="margin:5px 0 0;font-size:11px;">Plan your trip, check your bookings, and stay updated.</p>
    </section>

    <div class="pp-stats">
        <x-pp.stat label="Total Trips Today"  :value="$stats['trips_today']" icon="bi-bus-front"        color="blue" />
        <x-pp.stat label="My Bookings"        :value="$stats['bookings']"    icon="bi-ticket-perforated" color="green" />
        <x-pp.stat label="Active Routes"      :value="$stats['routes']"      icon="bi-geo-alt"           color="purple" />
        <x-pp.stat label="Pending Complaints" :value="$stats['complaints']"  icon="bi-exclamation-triangle" color="red" />
    </div>

    <div class="pp-grid">
        <x-card title="Upcoming Trips" icon="bi-bus-front">
            <x-slot:actions><a href="{{ route('user.trips') }}">View All Trips →</a></x-slot:actions>
            <div class="tt-table-wrap"><table class="tt-table">
                <thead><tr><th>Date</th><th>Time</th><th>Route</th><th>Bus No.</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($upcoming as $t)
                    <tr>
                        <td>{{ $t->trip_date->format('M j') }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->departure_time)->format('h:i A') }}</td>
                        <td>{{ $t->route }}</td>
                        <td>{{ $t->vehicle?->plate_no ?? '—' }}</td>
                        <td><x-status-badge :status="ucwords(str_replace('_', ' ', $t->status))" /></td>
                        <td><a href="{{ route('user.bookings.create', ['trip' => $t->id]) }}">Book →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tt-empty">No upcoming trips.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </x-card>

        <x-card title="Terminal Overview" icon="bi-bar-chart">
            @php
                $max = max(1, $days->max('count'));
                $pts = $days->values()->map(fn ($d, $i) => [30 + $i * 60, 130 - ($d['count'] / $max) * 100]);
            @endphp
            <div class="pp-chart">
                <small style="color:#6f93b8">Daily bookings (all passengers)</small>
                <svg viewBox="0 0 300 160" preserveAspectRatio="none">
                    <polyline fill="none" stroke="#0a84ff" stroke-width="2" points="{{ $pts->map(fn ($p) => $p[0] . ',' . $p[1])->implode(' ') }}"/>
                    @foreach ($pts as $i => $p)
                        <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3" fill="#0a84ff"/>
                        <text x="{{ $p[0] }}" y="{{ $p[1] - 8 }}" font-size="9" text-anchor="middle" fill="#0a2f6b">{{ $days[$i]['count'] }}</text>
                        <text x="{{ $p[0] }}" y="152" font-size="9" text-anchor="middle" fill="#6f93b8">{{ $days[$i]['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </x-card>
    </div>

    <div class="pp-grid">
        <x-card title="Recent Bookings" icon="bi-ticket-perforated">
            <x-slot:actions><a href="{{ route('user.bookings.index') }}">View All →</a></x-slot:actions>
            <ul class="pp-list">
                @forelse ($recent as $b)
                    <li>
                        <div>{{ $b->route }}<small>{{ $b->ticket_no }} · {{ $b->issued_at->format('M j, Y h:i A') }}</small></div>
                        <x-status-badge :status="ucfirst($b->status)" />
                    </li>
                @empty
                    <li>You have no bookings yet.</li>
                @endforelse
            </ul>
        </x-card>

        <x-card title="Quick Links" icon="bi-link-45deg">
            <x-pp.quick :items="[
                ['Book a Trip',     route('user.bookings.create'),     'bi-ticket-perforated', 'blue'],
                ['View Routes',     route('user.routes'),              'bi-geo-alt',           'green'],
                ['My Bookings',     route('user.bookings.index'),      'bi-calendar-check',    'purple'],
                ['File a Complaint',route('user.complaints.create'),   'bi-chat-left-text',    'red'],
            ]" />
        </x-card>
    </div>
@endsection