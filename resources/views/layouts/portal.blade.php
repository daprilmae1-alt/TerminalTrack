<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->check() ? auth()->user()->setting('theme') : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TerminalTrack') – TerminalTrack</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
@php
    $me = auth()->user();
    // One shared shell, two menus (company / passenger): [route, icon, label, active-pattern]
    if ($me->isCompany()) {
        $sub = $me->company?->name ?? 'Company';
        $nav = [['company.dashboard','📊','Dashboard','company.dashboard'],['company.vehicles.index','🚌','My Vehicles','company.vehicles.*'],
                ['company.routes.index','🧭','Routes & Fares','company.routes.*'],['company.standby.index','🧍','Standby & Boarding','company.standby.*'],
                ['company.personnel.index','🪪','Drivers & Conductors','company.personnel.*'],['company.sales.index','📋','Sales & Fees','company.sales.*']];
        $bell = null;
    } else {
        $sub = 'Bus Terminal Management System';
        $nav = [['user.dashboard','🏠','Dashboard','user.dashboard'],['user.trips.index','🚌','Trips','user.trips.*'],['user.bus-routes.index','📍','Routes','user.bus-routes.*'],
                ['user.bookings.index','🎫','My Booking','user.bookings.*'],['user.announcements.index','📢','Announcement','user.announcements.*'],
                ['user.profile.show','👤','My Profile','user.profile.*'],['user.complaints.index','💬','Complaints','user.complaints.*'],
                ['user.lost.index','💼','Lost & Found','user.lost.*'],['user.settings.show','⚙️','Settings','user.settings.*']];
        $bell = route('user.announcements.index');
    }
@endphp
<div class="app">
    <aside class="sidebar">
        <div class="logo"><span style="font-size:28px">🚌</span><div><b>Terminal<i>Track</i></b><small>{{ $sub }}</small></div></div>
        @foreach ($nav as [$route, $icon, $label, $pattern])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">{{ $icon }} {{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="lo">🚪 Log out</button></form>
    </aside>
    <main>
        <div class="top">
            @if ($bell)<a href="{{ $bell }}" title="Announcements">🔔</a>@endif
            <div class="av">{{ strtoupper(substr($me->name, 0, 1)) }}</div>
            @if ($me->isCompany())
                <div><b>Terminal<span style="color:var(--pri)">Track</span></b><br><small style="color:var(--mut)">{{ $sub }}</small></div>
            @else
                <div><b>{{ $me->name }}</b><br><small style="color:var(--mut)">{{ $me->roleLabel() }}</small></div>
            @endif
        </div>
        @if (session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
        @if ($errors->any())<div class="flash er"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
<script>
// Generic "edit" dialog: <button data-dialog="id" data-action="url" data-field="value" …> fills the dialog's form and opens it.
function editRow(btn) {
    const d = document.getElementById(btn.dataset.dialog), f = d.querySelector('form');
    f.action = btn.dataset.action;
    Object.keys(btn.dataset).forEach(k => { const el = f.elements.namedItem(k); if (el && k !== 'action') el.value = btn.dataset[k]; });
    d.showModal();
}
</script>
</body>
</html>
