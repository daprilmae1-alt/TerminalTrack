<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Trip Logs Report</title>
    <link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
</head>
<body class="tl-print">
    <h1>TerminalTrack - Trip Logs Report</h1>
    <p>Generated {{ date('F j, Y g:i A') }} &middot; {{ count($rows) }} record(s)</p>

    @include('pages.reports.trip-logs-table', ['rows' => $rows, 'selected' => $selected])

    <script>window.onload = () => window.print();</script>
</body>
</html>