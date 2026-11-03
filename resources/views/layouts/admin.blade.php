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
    <link rel="stylesheet" href=https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            font-family:Inter,Arial,"Liberation Sans",sans-serif;
            font-size:12px;color:#0b3d7a;background:#eef6fd;
            -webkit-font-smoothing:antialiased;
        }
        a{color:inherit;text-decoration:none}
        svg{display:block}

        /* ---------- sidebar ---------- */
        .side{
            position:fixed;inset:0 auto 0 0;width:133px;z-index:20;
            background:linear-gradient(180deg,#0b4ea6 0%,#0a3f87 55%,#082f68 100%);
            color:#fff;overflow-y:auto;
            transition:transform .2s;
        }
        .logo{height:65px;padding:15px 8px 0}
        .logo b{font-size:15px;font-weight:700;letter-spacing:-.2px;display:block}
        .logo b span{color:#2da2ff}
        .logo small{display:block;font-size:6px;margin-top:1px;opacity:.9}
        .nav a,.nav button,.nav summary{
            display:flex;align-items:center;gap:5px;width:100%;
            height:31px;padding:0 6px;
            font:inherit;font-size:11.5px;white-space:nowrap;color:#fff;
            background:none;border:0;cursor:pointer;text-align:left;list-style:none;
        }
        .nav summary::-webkit-details-marker{display:none}
        .nav svg{width:13px;height:13px;flex:none}
        .nav .chev{width:7px;height:7px;margin-left:2px;opacity:.9}
        .nav a:hover,.nav button:hover,.nav summary:hover{background:rgba(255,255,255,.08)}
        .nav .on{background:#0a84ff}
        .nav details[open]>summary .chev{transform:rotate(90deg)}
        .sub a{height:26px;padding-left:24px;font-size:10px;opacity:.92}
        .sub a.on{background:#0a84ff;opacity:1}

        /* ---------- top bar ---------- */
        .main{margin-left:133px;min-height:100vh}
        .top{
            height:52px;background:#fff;display:flex;align-items:center;justify-content:space-between;
            padding:0 22px 0 19px;
        }
        .burger{border:0;background:none;color:#0a6fd8;cursor:pointer}
        .burger svg{width:17px;height:17px}
        .who{display:flex;align-items:center;gap:14px}
        .bell{position:relative;color:#0a84ff}
        .bell svg{width:18px;height:18px}
        .bell i{
            position:absolute;top:-5px;right:-6px;min-width:11px;height:11px;border-radius:6px;
            background:#ef4444;color:#fff;font:600 7px/11px Inter,Arial,sans-serif;text-align:center;font-style:normal;
        }
        .avatar{width:28px;height:28px;border-radius:50%;background:#0a84ff;color:#fff;display:grid;place-items:center}
        .avatar svg{width:16px;height:16px}
        .who b{display:block;font-size:12px;font-weight:700;color:#0a4aa0}
        .who small{display:block;font-size:8px;color:#5a7fa8;margin-top:1px}

        .content{padding:6px 22px 24px 17px}
        body.collapsed .side{transform:translateX(-100%)}
        body.collapsed .main{margin-left:0}

        @media (max-width:820px){
            .side{transform:translateX(-100%)}
            .main{margin-left:0}
            body.open .side{transform:none}
        }
    </style>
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

<script>
    document.getElementById('burger').addEventListener('click', function () {
        document.body.classList.toggle(window.innerWidth > 820 ? 'collapsed' : 'open');
    });
</script>
</body>
</html>
