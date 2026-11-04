<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Awaiting approval – TerminalTrack</title><link rel="stylesheet" href="{{ asset('css/portal.css') }}"></head>
<body><div class="auth"><div class="card" style="text-align:center">
<h2 style="margin-top:0">🚌 Terminal<span style="color:var(--pri)">Track</span></h2>
@if ($company?->status === 'Suspended')
    <p><b>{{ $company->name }}</b> is currently suspended.</p>
    <p class="muted">Please contact the terminal administrator to restore your account.</p>
@else
    <p><b>{{ $company?->name ?? 'Your company' }}</b> is waiting for approval.</p>
    <p class="muted">The terminal administrator reviews every new company. You can use the portal as soon as it is approved.</p>
@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn o">Log out</button></form>
</div></div></body></html>
