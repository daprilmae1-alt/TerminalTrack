<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Trip Logs Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 24px; color: #1f2d3d; }
        h1 { color: #0a3d8f; margin-bottom: 4px; }
        p { margin: 0 0 16px; color: #5b6b7f; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #e8f0fb; color: #0a3d8f; }
        th, td { border: 1px solid #c9dbf4; padding: 8px; text-align: left; font-size: 13px; }
    </style>
</head>
<body>
    <h1>TerminalTrack - Trip Logs Report</h1>
    <p>Generated {{ date('F j, Y g:i A') }} &middot; {{ count($rows) }} record(s)</p>

    @include('pages.reports.trip-logs-table', ['rows' => $rows, 'selected' => $selected])

    <script>window.onload = () => window.print();</script>
</body>
</html>