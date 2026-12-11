<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · TerminalTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
<link rel="stylesheet" href="{{ asset('css/company.css') }}">
<link rel="stylesheet" href="{{ asset('css/company-dashboard.css') }}">
</head>
<body>
@php
    use Illuminate\Support\Facades\Route as R;

    /*
     | [0 label, 1 icon, 2 route name, 3 active patterns, 4 optional #anchor, 5 children, 6 open-by-default]
     | Children: [label, route name, active patterns, icon]
     | Missing routes fall back to "#".
     |
     | Dropdowns stay closed and only open by themselves while you are on one of their pages.
     */
        $nav = [
        ['Dashboard', 'bi-house-door', 'company.dashboard', ['company.dashboard']],
        ['Vehicles',           'bi-bus-front',        'company.vehicles.index', ['company.vehicles.*'], '', [
            ['Vehicle List',         'company.vehicles.index',  ['company.vehicles.index', 'company.vehicles.edit', 'company.vehicles.update'], 'bi-bus-front'],
            ['Vehicle Registration', 'company.vehicles.create', ['company.vehicles.create', 'company.vehicles.store'],                          'bi-plus-circle'],
        ]],
        ['Routes', 'bi-signpost-split', 'company.routes.manage', ['company.routes.*'], '', [
            ['Routes Management', 'company.routes.manage',    ['company.routes.manage*'],                          'bi-signpost-split'],
            ['Add Route',         'company.routes.create',    ['company.routes.create', 'company.routes.store'],   'bi-plus-circle'],
            ['Add Fare',          'company.routes.index',     ['company.routes.index', 'company.routes.fares'],    'bi-cash-coin'],
            ['Fare List',         'company.routes.fare-list', ['company.routes.fare-list'],                        'bi-list-ul'],
        ]],
        ['Staff', 'bi-people', 'company.staff.index',
        ['company.staff.index', 'company.staff.create', 'company.staff.store', 'company.staff.edit', 'company.staff.update', 'company.staff.destroy'],
        '', [
            ['My Drivers / Conductors', 'company.staff.index',  ['company.staff.index', 'company.staff.edit', 'company.staff.update', 'company.staff.destroy'], 'bi-people'],
            ['Add Driver / Conductor',  'company.staff.create', ['company.staff.create', 'company.staff.store'],                                               'bi-person-plus'],
        ]],
        ['Assignments', 'bi-clipboard-check', 'company.staff.assignments',
            ['company.staff.assignments', 'company.staff.assignments.create', 'company.staff.assignments.show', 'company.staff.assign', 'company.staff.assignment.*'],
            '', [
                ['Add Vehicle Assignments', 'company.staff.assignments.create', ['company.staff.assignments.create', 'company.staff.assign'],                                            'bi-clipboard-plus'],
                ['My Vehicle Assignments',  'company.staff.assignments',        ['company.staff.assignments', 'company.staff.assignments.show', 'company.staff.assignment.*'],   'bi-clipboard-check'],
            ]],
        ['Trips / Schedule', 'bi-calendar3', 'company.standby.index',
        ['company.standby.index', 'company.standby.create', 'company.standby.schedule', 'company.standby.transition'], '', [
            ['Standby & Boarding', 'company.standby.index',  ['company.standby.index', 'company.standby.transition'],   'bi-people'],
            ['Schedule a Trip',    'company.standby.create', ['company.standby.create', 'company.standby.schedule'],    'bi-calendar-plus'],
        ]],

        ['Sales', 'bi-cart', 'company.sales.index', ['company.sales.*', 'company.fees.*', 'company.refunds.*'], '', [
            ['Sales List',               'company.sales.index',   ['company.sales.*'],     'bi-list-ul'],
            ['Cancellations / Refunds',  'company.refunds.index', ['company.refunds.*'],   'bi-arrow-counterclockwise'],
        ]],

        ['Complaints',    'bi-chat-left-text', 'company.complaints.index',    ['company.complaints.*']],
        ['Lost & Found',  'bi-briefcase',      'company.lost-found.index',    ['company.lost-found.*']],
        ['Announcements', 'bi-megaphone',      'company.announcements.index', ['company.announcements.*']],

        ['Reports', 'bi-file-earmark-text', 'company.reports.index', ['company.reports.*'], '', [
            ['Reports',       'company.reports.index', ['company.reports.index'],          'bi-bar-chart'],
            ['Sales Reports', 'company.reports.sales', ['company.reports.sales', 'company.reports.sales.*'], 'bi-receipt'],
        ]],

        ['Profile',  'bi-person', 'company.profile.edit',   ['company.profile.*']],
        ['Settings', 'bi-gear', 'company.settings.index', ['company.settings.*']],
    ];
    $user = auth()->user();
@endphp

<div class="tt-shell">

  {{-- Sidebar --}}
  <aside class="tt-sidebar" aria-label="Main navigation">
    <div class="tt-brand">
      <div class="tt-brand__name">Terminal<span>Track</span></div>
      <div class="tt-brand__tag">Bus Terminal Management System</div>
    </div>

    <ul class="co-nav">
      @foreach($nav as $item)
        @php
            [$label, $icon, $routeName, $match] = $item;
            $anchor    = $item[4] ?? '';
            $children  = $item[5] ?? null;
            $forceOpen = $item[6] ?? false;
            $active    = $match && request()->routeIs(...$match);
            $isOpen    = $active || $forceOpen;
            $href      = R::has($routeName) ? route($routeName) . $anchor : '#';
        @endphp

        @if($children)
          <li class="{{ $isOpen ? 'is-open' : '' }} {{ $active ? 'is-parent-active' : '' }}">
            <button type="button" class="co-nav__toggle" data-co-toggle aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
              <i class="bi {{ $icon }}"></i> <span>{{ $label }}</span>
              <i class="bi bi-chevron-right co-nav__chev"></i>
            </button>
            <ul class="co-sub">
              @foreach($children as [$cLabel, $cRoute, $cMatch, $cIcon])
                <li class="{{ request()->routeIs(...$cMatch) ? 'is-active' : '' }}">
                  <a href="{{ R::has($cRoute) ? route($cRoute) : '#' }}"><span>{{ $cLabel }}</span></a>
                </li>
              @endforeach
            </ul>
          </li>
        @else
          <li class="{{ $active ? 'is-active' : '' }}">
            <a href="{{ $href }}"><i class="bi {{ $icon }}"></i> <span>{{ $label }}</span></a>
          </li>
        @endif
      @endforeach

      <li>
        <form id="logoutForm" method="POST" action="{{ route('company.logout') }}">
          @csrf
          <button type="submit"><i class="bi bi-box-arrow-left"></i> <span>Log out</span></button>
        </form>
      </li>
    </ul>

    {{-- Decorative illustration --}}
    <svg class="co-sidebar__art" viewBox="0 0 260 170" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
      <path d="M0 80 C50 40 90 60 130 75 C180 95 220 60 260 70 V170 H0Z" fill="#0f55bd" opacity=".55"/>
      <path d="M0 110 C60 85 120 110 180 95 C215 87 240 92 260 98 V170 H0Z" fill="#0b4aa8" opacity=".85"/>
      <g>
        <rect x="14" y="78" width="150" height="62" rx="14" fill="#1565d8"/>
        <rect x="24" y="88" width="132" height="26" rx="6" fill="#0b4aa8"/>
        <g fill="#2f85f0">
          <rect x="30" y="92" width="24" height="18" rx="3"/>
          <rect x="60" y="92" width="24" height="18" rx="3"/>
          <rect x="90" y="92" width="24" height="18" rx="3"/>
          <rect x="120" y="92" width="30" height="18" rx="3"/>
        </g>
        <circle cx="48" cy="142" r="12" fill="#06316c"/><circle cx="48" cy="142" r="5" fill="#2f85f0"/>
        <circle cx="128" cy="142" r="12" fill="#06316c"/><circle cx="128" cy="142" r="5" fill="#2f85f0"/>
      </g>
    </svg>
  </aside>

  {{-- Main --}}
  <div class="tt-main">
    <header class="tt-topbar">
      <div class="tt-topbar__left">
        <button type="button" data-sidebar-toggle aria-label="Toggle menu"><i class="bi bi-list"></i></button>
      </div>
      <div class="tt-topbar__right">
        <button type="button" class="tt-bell" aria-label="Notifications">
          <i class="bi bi-bell"></i>
        </button>
        <div class="tt-user">
          <span class="tt-avatar"><i class="bi bi-person"></i></span>
          <div>
            <strong>{{ $user->name }}</strong>
            <small>Company</small>
          </div>
        </div>
      </div>
    </header>

    <main class="tt-content">
      @if(session('error'))
        <div class="tt-alert" data-flash style="background:#fdecec;color:#a52a2e;border-color:#f5c2c4">{{ session('error') }}</div>
      @endif
      @if(session('success'))
        <div class="tt-alert" data-flash>{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="tt-alert tt-alert--error">
          <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<script src="{{ asset('js/terminaltrack.js') }}" defer></script>
<script src="{{ asset('js/company.js') }}" defer></script>
<script>
    setTimeout(function () {
        document.querySelectorAll('[data-flash]').forEach(function (el) { el.remove(); });
    }, 4000);
</script>
</body>
</html>