<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sales Report · TerminalTrack</title>
{{-- palitan ng actual path ng CSS file mo --}}
<link rel="stylesheet" href="{{ asset('css/company.css') }}">
</head>
<body class="co-print" onload="window.print()">
  <h1>TerminalTrack – Sales Report</h1>
  <p class="meta">
    Company: {{ auth()->user()->name }}<br>
    Period: {{ $from->format('M j, Y') }} – {{ $to->format('M j, Y') }}<br>
    Route: {{ $routeLabel }}<br>
    Generated: {{ now()->format('M j, Y h:i A') }}
  </p>

  @include('company.reports._sales')
</body>
</html>