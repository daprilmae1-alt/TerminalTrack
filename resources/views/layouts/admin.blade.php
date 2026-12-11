<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — TerminalTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
    @stack('styles')
    <script src="{{ asset('js/terminaltrack.js') }}" defer></script>
</head>
<body>
@php
    $is = fn (...$p) => request()->routeIs(...$p);
    $user = auth()->user();
@endphp

<aside class="side">
    <div class="logo"><b>Terminal<span>Track</span></b><small>Bus Terminal Management System</small></div>

    <nav class="nav">
        @php
            $menu = [
                ['Dashboard', null, 'dashboard', []],
                ['Schedule', null, null, [
                    'Trip Schedule' => 'schedule.trips',
                    'Standby Units' => 'schedule.standby',
                    'Loading Queue' => 'schedule.queue',
                    'Driver & Conductor' => 'schedule.assignments',
                    'Departure Status' => 'schedule.departures',
                ]],
                ['Routes', null, null, [
                    'Route Management' => 'routes.index',
                    'Stops / Terminals' => 'routes.stops',
                    'Fare Management' => 'routes.fares',
                ]],
                ['Vehicles', null, null, [
                    'Vehicle List' => 'vehicles.index',
                    'Vehicle Registration' => 'vehicles.create',
                ]],
                ['Tickets', null, null, [
                    'Booking' => 'tickets.bookings',
                    'Cancellations/Refunds' => 'tickets.refunds',
                    'Payments' => 'tickets.payments',
                    'Boarding & Manifest' => 'tickets.manifest',
                ]],
                ['Passengers', null, null, [
                    'Passengers' => 'passengers.index',
                    'Booking History' => 'passengers.history',
                    'Complaints' => 'passengers.complaints',
                    'Lost & Found' => 'passengers.lost-found',
                ]],
                ['Finance', null, 'finance.index', []],
                ['Announcements', null, 'announcements.index', []],
                ['Reports', null, null, [
                    'Trip Logs' => 'reports.trip-logs',
                    'Ticket Sales' => 'reports.ticket-sales',
                    'Revenue' => 'reports.revenue',
                    'Queue Activity' => 'reports.queue-activity',
                ]],
                ['User Management', null, 'users.index', []],
                ['Settings', null, 'settings.index', []],
            ];
        @endphp

        @foreach ($menu as [$label, $icon, $route, $children])
            @if (count($children))
                <details>
                    <summary>{{ $label }}</summary>
                    <div class="sub">
                        @foreach ($children as $text => $r)
                            <a href="{{ route($r) }}">{{ $text }}</a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ route($route) }}">{{ $label }}</a>
            @endif
        @endforeach

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </nav>
</aside>

<div class="main">
    <header class="top">
        <button class="burger" id="burger" aria-label="Toggle menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="who">
            <span class="bell">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></svg>
                @if (($openComplaints ?? 0) > 0)<i>{{ $openComplaints }}</i>@endif
            </span>
            <span class="avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg></span>
            <span><b>{{ $user->name }}</b><small>{{ ucfirst($user->role === 'admin' ? 'Administrator' : $user->role) }}</small></span>
        </div>
    </header>

    <main class="content">@yield('content')</main>
</div>

</body>
</html>