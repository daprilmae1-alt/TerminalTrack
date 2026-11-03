@php
    /*
     | Sidebar menu definition.
     | - 'route'   : named route the link points to
     | - 'match'   : extra route-name patterns that should keep the item highlighted
     | - 'children': makes the entry an expandable group
     */
    $menu = [
        ['label' => 'Dashboard', 'icon' => 'bi-house-door', 'route' => 'dashboard'],
        ['label' => 'Schedule', 'icon' => 'bi-calendar3', 'children' => [
            ['label' => 'Trip Schedule',                'route' => 'schedule.trips',       'match' => ['schedule.trips.*']],
            ['label' => 'Standby Units',                'route' => 'schedule.standby',     'match' => ['schedule.standby.*']],
            ['label' => 'Loading Queue',                'route' => 'schedule.queue',       'match' => ['schedule.queue.*']],
            ['label' => 'Driver & Conductor Assignment','route' => 'schedule.assignments', 'match' => ['schedule.assignments.*']],
            ['label' => 'Departure Status',             'route' => 'schedule.departures',  'match' => ['schedule.departures.*']],
        ]],
        ['label' => 'Routes', 'icon' => 'bi-signpost-split', 'children' => [
            ['label' => 'Route Management', 'route' => 'routes.index', 'match' => ['routes.create', 'routes.store', 'routes.edit', 'routes.update']],
            ['label' => 'Stops / Terminals','route' => 'routes.stops', 'match' => ['routes.stops.*']],
            ['label' => 'Fare Management',  'route' => 'routes.fares', 'match' => ['routes.fares.*']],
        ]],
        ['label' => 'Vehicles', 'icon' => 'bi-bus-front', 'children' => [
            ['label' => 'Vehicle List',         'route' => 'vehicles.index',  'match' => ['vehicles.edit', 'vehicles.update']],
            ['label' => 'Vehicle Registration', 'route' => 'vehicles.create', 'match' => ['vehicles.store']],
        ]],
        ['label' => 'Tickets', 'icon' => 'bi-ticket-perforated', 'children' => [
            ['label' => 'Booking',                 'route' => 'tickets.bookings', 'match' => ['tickets.bookings.*']],
            ['label' => 'Cancellations/Refunds', 'route' => 'tickets.refunds', 'match' => ['tickets.refunds.*']],
            ['label' => 'Payments', 'route' => 'tickets.payments', 'match' => ['tickets.payments.*']],
            ['label' => 'Boarding & Manifest', 'route' => 'tickets.manifest', 'match' => ['tickets.manifest.*']],
        ]],
        ['label' => 'Passengers', 'icon' => 'bi-people', 'children' => [
            ['label' => 'Passengers', 'route' => 'passengers.index', 'match' => ['passengers.create', 'passengers.store', 'passengers.edit', 'passengers.update']],
            ['label' => 'Booking History','route' => 'passengers.history', 'match' => ['passengers.history.*']],
            ['label' => 'Complaints', 'route' => 'passengers.complaints', 'match' => ['passengers.complaints.*']],
            ['label' => 'Lost & Found', 'route' => 'passengers.lost-found', 'match' => ['passengers.lost-found.*']],
        ]],
        ['label' => 'Finance', 'icon' => 'bi-wallet2', 'route' => 'finance.index', 'match' => ['finance.*']],
        ['label' => 'Announcements', 'icon' => 'bi-megaphone', 'route' => 'announcements.index', 'match' => ['announcements.*']],
        ['label' => 'Reports', 'icon' => 'bi-file-earmark-text', 'children' => [
            ['label' => 'Trip Logs',      'route' => 'reports.trip-logs',      'match' => ['reports.trip-logs.*']],
            ['label' => 'Ticket Sales',   'route' => 'reports.ticket-sales',   'match' => ['reports.ticket-sales.*']],
            ['label' => 'Revenue',        'route' => 'reports.revenue',        'match' => ['reports.revenue.*']],
            ['label' => 'Queue Activity', 'route' => 'reports.queue-activity', 'match' => ['reports.queue-activity.*']],
        ]],
        ['label' => 'User Management', 'icon' => 'bi-person-gear', 'route' => 'users.index', 'match' => ['users.*']],
        ['label' => 'Settings',        'icon' => 'bi-gear',         'route' => 'settings.index'],
    ];

    $isActive = fn (array $item) => request()->routeIs(array_merge([$item['route']], $item['match'] ?? []));
@endphp

<aside class="tt-sidebar" aria-label="Main navigation">
    <div class="tt-brand">
        <div class="tt-brand__name">Terminal<span>Track</span></div>
        <div class="tt-brand__tag">Bus Terminal Management System</div>
    </div>

    <ul class="tt-nav">
        @foreach ($menu as $item)
            @if (isset($item['children']))
                @php $open = collect($item['children'])->contains(fn ($c) => $isActive($c)); @endphp
                <li class="{{ $open ? 'is-open' : '' }}">
                    <button type="button" data-nav-toggle aria-expanded="{{ $open ? 'true' : 'false' }}">
                        <i class="bi {{ $item['icon'] }}"></i> {{ $item['label'] }}
                        <i class="bi bi-chevron-right"></i>
                    </button>
                    <ul class="tt-sub">
                        @foreach ($item['children'] as $child)
                            <li class="{{ $isActive($child) ? 'is-active' : '' }}">
                                <a href="{{ route($child['route']) }}">{{ $child['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @else
                <li class="{{ $isActive($item) ? 'is-active' : '' }}">
                    <a href="{{ route($item['route']) }}"><i class="bi {{ $item['icon'] ?? 'bi-circle' }}"></i> {{ $item['label'] }}</a>
                </li>
            @endif
        @endforeach

        <li>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-left"></i> Log out</button>
            </form>
        </li>
    </ul>
</aside>