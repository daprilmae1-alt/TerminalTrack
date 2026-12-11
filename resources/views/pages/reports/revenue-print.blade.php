<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Revenue Report</title>
    <link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
</head>
<body class="rr-print">
    <h1>TerminalTrack - Revenue Report</h1>
    <p>Generated {{ date('F j, Y g:i A') }} &middot; {{ count($rows) }} ticket(s)</p>

    @include('pages.reports.revenue-table', ['rows' => $rows])

    <script>window.onload = () => window.print();</script>
</body>
</html>