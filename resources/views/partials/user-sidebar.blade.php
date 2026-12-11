@php
    $menu = [
        ['Dashboard',    'bi-house-door',        'dashboard.user',       ['dashboard.user']],
        ['Trips',        'bi-calendar3',         'user.trips',           ['user.trips']],
        ['Routes',       'bi-signpost-split',    'user.routes',          ['user.routes']],
        ['My Booking',   'bi-ticket-perforated', 'user.bookings.index',  ['user.bookings.*']],
        ['Announcement', 'bi-megaphone',         'user.announcements',   ['user.announcements']],
        ['My Profile',   'bi-person',            'user.profile',         ['user.profile*']],
        ['Complaints',   'bi-chat-left-text',    'user.complaints.index',['user.complaints.*']],
        ['Lost & Found', 'bi-briefcase',         'user.lost-found.index',['user.lost-found.*']],
        ['Settings',     'bi-gear',              'user.settings',        ['user.settings*']],
    ];
@endphp

<aside class="tt-sidebar" aria-label="Main navigation">
    <div class="tt-brand">
        <div class="tt-brand__name">Terminal<span>Track</span></div>
        <div class="tt-brand__tag"> Terminal Management System</div>
    </div>

    <ul class="tt-nav">
        @foreach ($menu as [$label, $icon, $route, $match])
            <li class="{{ request()->routeIs($match) ? 'is-active' : '' }}">
                <a href="{{ route($route) }}"><i class="bi {{ $icon }}"></i> {{ $label }}</a>
            </li>
        @endforeach

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-left"></i> Log out</button>
            </form>
        </li>
    </ul>
</aside>
