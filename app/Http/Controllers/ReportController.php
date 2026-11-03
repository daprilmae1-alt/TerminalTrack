<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Sample data from the design – replace with Eloquent queries.

    private function sales(): array
    {
        return [
            ['ticket' => 'TK-001', 'route' => 'Manila - Baguio',  'passenger' => 'Juan Dela Cruz', 'amount' => 450, 'method' => 'Cash',  'date' => '2025-06-01'],
            ['ticket' => 'TK-002', 'route' => 'Manila - Baguio',  'passenger' => 'Maria Santos',   'amount' => 450, 'method' => 'GCash', 'date' => '2025-06-01'],
            ['ticket' => 'TK-003', 'route' => 'Cebu - Davao',     'passenger' => 'Jose Reyes',     'amount' => 650, 'method' => 'Cash',  'date' => '2025-06-01'],
            ['ticket' => 'TK-004', 'route' => 'Manila - Baguio',  'passenger' => 'Ana Lopez',      'amount' => 450, 'method' => 'Cash',  'date' => '2025-06-01'],
            ['ticket' => 'TK-005', 'route' => 'Manila - Baguio',  'passenger' => 'Pedro Garcia',   'amount' => 450, 'method' => 'GCash', 'date' => '2025-06-01'],
            ['ticket' => 'TK-006', 'route' => 'Manila - Dagupan', 'passenger' => 'Liza Mendoza',   'amount' => 400, 'method' => 'Cash',  'date' => '2025-06-01'],
        ];
    }

    public function tripLogs()
    {
        $logs = [
            ['trip' => 'TRP-001', 'route' => 'Manila - Baguio',  'plate' => 'TC-001', 'driver' => 'Driver A', 'departure' => '08:00 AM', 'arrival' => '02:00 PM', 'status' => 'Completed'],
            ['trip' => 'TRP-002', 'route' => 'Manila - Baguio',  'plate' => 'TC-002', 'driver' => 'Driver B', 'departure' => '09:00 AM', 'arrival' => '03:00 PM', 'status' => 'Completed'],
            ['trip' => 'TRP-003', 'route' => 'Cebu - Davao',     'plate' => 'TC-003', 'driver' => 'Driver C', 'departure' => '10:00 AM', 'arrival' => '04:00 PM', 'status' => 'Pending'],
            ['trip' => 'TRP-004', 'route' => 'Manila - Baguio',  'plate' => 'TC-004', 'driver' => 'Driver A', 'departure' => '11:00 AM', 'arrival' => '05:00 PM', 'status' => 'Completed'],
            ['trip' => 'TRP-005', 'route' => 'Manila - Baguio',  'plate' => 'TC-005', 'driver' => 'Driver B', 'departure' => '12:00 PM', 'arrival' => '06:00 PM', 'status' => 'Completed'],
            ['trip' => 'TRP-006', 'route' => 'Surigao - Tandag', 'plate' => 'TC-006', 'driver' => 'Driver C', 'departure' => '01:00 PM', 'arrival' => '07:00 PM', 'status' => 'Cancelled'],
        ];

        return view('pages.reports.trip-logs', ['logs' => $logs, 'routes' => collect($logs)->pluck('route')->unique()]);
    }

    public function ticketSales()
    {
        $sales = $this->sales();

        $summary = [
            ['label' => 'Total Sales',  'value' => '₱24,120.00', 'icon' => 'bi-credit-card-2-front', 'color' => 'blue'],
            ['label' => 'Tickets Sold', 'value' => '1,287',      'icon' => 'bi-ticket-perforated',   'color' => 'blue'],
            ['label' => 'Refunds',      'value' => '₱1,450.00',  'icon' => 'bi-arrow-counterclockwise', 'color' => 'pink'],
            ['label' => 'Net Revenue',  'value' => '₱22,670.00', 'icon' => 'bi-wallet2',             'color' => 'green'],
        ];

        return view('pages.reports.ticket-sales', [
            'sales'   => $sales,
            'summary' => $summary,
            'routes'  => collect($sales)->pluck('route')->unique(),
            'methods' => ['Cash', 'GCash', 'Pay Maya'],
        ]);
    }

        // Sample revenue data (replace with your database query later)
    private function revenueData(): array
    {
        return [
            ['ticket_no' => 'TK-001', 'route' => 'Manila - Baguio', 'passenger' => 'Juan Dela Cruz', 'amount' => 450, 'method' => 'Cash',  'date' => '2025-06-01'],
            ['ticket_no' => 'TK-002', 'route' => 'Manila - Baguio', 'passenger' => 'Maria Santos',   'amount' => 450, 'method' => 'GCash', 'date' => '2025-06-01'],
            ['ticket_no' => 'TK-003', 'route' => 'Cebu - Davao',    'passenger' => 'Jose Reyes',     'amount' => 650, 'method' => 'Cash',  'date' => '2025-06-01'],
            ['ticket_no' => 'TK-004', 'route' => 'Cebu - Davao',    'passenger' => 'Ana Lopez',      'amount' => 650, 'method' => 'GCash', 'date' => '2025-06-02'],
            ['ticket_no' => 'TK-005', 'route' => 'Manila - Baguio', 'passenger' => 'Pedro Garcia',   'amount' => 450, 'method' => 'Cash',  'date' => '2025-06-02'],
            ['ticket_no' => 'TK-006', 'route' => 'Manila - Baguio', 'passenger' => 'Liza Mendoza',   'amount' => 200, 'method' => 'Cash',  'date' => '2025-06-03'],
        ];
    }

    // Display Export Revenue Report page
    public function exportRevenue()
    {
        $data = $this->revenueData();

        return view('pages.reports.export-revenue', [
            'data'    => $data,
            'reportTypes' => ['Revenue Report'],
            'routes'  => array_values(array_unique(array_column($data, 'route'))),
            'methods' => array_values(array_unique(array_column($data, 'method'))),
        ]);
    }

        // Display the Revenue page
    public function revenue()
    {
        // Sample data (replace with your database query later)
        $sales = [
            ['ticket' => 'TKT-0001', 'route' => 'Manila - Baguio', 'passenger' => 'Juan Dela Cruz', 'amount' => 450, 'method' => 'Cash',   'date' => '2026-11-01'],
            ['ticket' => 'TKT-0002', 'route' => 'Manila - Baguio', 'passenger' => 'Maria Santos',   'amount' => 450, 'method' => 'GCash',  'date' => '2026-11-01'],
            ['ticket' => 'TKT-0003', 'route' => 'Cebu - Davao',    'passenger' => 'Pedro Reyes',    'amount' => 600, 'method' => 'Cash',   'date' => '2026-11-02'],
            ['ticket' => 'TKT-0004', 'route' => 'Cebu - Davao',    'passenger' => 'Ana Mendoza',    'amount' => 600, 'method' => 'Card',   'date' => '2026-11-02'],
            ['ticket' => 'TKT-0005', 'route' => 'Davao - Tagum',   'passenger' => 'Mark Torres',    'amount' => 120, 'method' => 'GCash',  'date' => '2026-11-03'],
        ];

        $routes  = array_values(array_unique(array_column($sales, 'route')));
        $methods = ['Cash', 'GCash', 'Card'];

        return view('pages.reports.revenue', compact('sales', 'routes', 'methods'));
    }

    // Download the revenue export file
    public function downloadRevenue(Request $request)
    {
        $request->validate([
            'report_type' => 'required|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'route'       => 'nullable|string',
            'method'      => 'nullable|string',
            'format'      => 'required|in:pdf,excel,csv',
        ]);

        // Apply filters
        $rows = array_values(array_filter($this->revenueData(), function ($r) use ($request) {
            if ($request->filled('start_date') && $r['date'] < $request->start_date) return false;
            if ($request->filled('end_date') && $r['date'] > $request->end_date) return false;
            if ($request->filled('route') && $r['route'] !== $request->route) return false;
            if ($request->filled('method') && $r['method'] !== $request->method) return false;
            return true;
        }));

        $filename = 'revenue-report-' . date('Ymd-His');

        // CSV
        if ($request->format === 'csv') {
            return response()->streamDownload(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly
                fputcsv($out, ['Ticket No.', 'Route', 'Passenger Name', 'Amount', 'Method', 'Date']);
                foreach ($rows as $r) {
                    fputcsv($out, [$r['ticket_no'], $r['route'], $r['passenger'], number_format($r['amount'], 2, '.', ''), $r['method'], $r['date']]);
                }
                fclose($out);
            }, $filename . '.csv', ['Content-Type' => 'text/csv']);
        }

        // Excel (HTML table that Excel opens, no package needed)
        if ($request->format === 'excel') {
            $html = '<meta charset="utf-8">' . view('pages.reports.revenue-table', ['rows' => $rows])->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
            ]);
        }

        // PDF (printable page, choose "Save as PDF" in the print dialog)
        return view('pages.reports.revenue-print', ['rows' => $rows]);
    }
        // Dropdown options for the Queue Activity form (replace with database queries later)
    private function queueOptions(): array
    {
        return [
            'vehicles'   => ['TC-001' => 45, 'TC-002' => 45, 'TC-003' => 50, 'TC-004' => 50, 'TC-005' => 40, 'TC-006' => 40],
            'routes'     => ['Manila - Baguio', 'Cebu - Davao', 'Manila - Bicol', 'Cagayan de Oro - Davao'],
            'activities' => ['Arrival', 'Departure', 'Boarding', 'Waiting in Queue', 'Maintenance Check'],
            'statuses'   => ['Waiting', 'Boarding', 'Departed', 'Completed', 'Cancelled'],
        ];
    }

        // Sample data (replace with your database queries later)
    private function queueVehicles(): array
    {
        return [
            ['plate_no' => 'TC-001', 'capacity' => 45],
            ['plate_no' => 'TC-002', 'capacity' => 45],
            ['plate_no' => 'TC-003', 'capacity' => 50],
            ['plate_no' => 'TC-004', 'capacity' => 50],
        ];
    }

    private function queueRoutes(): array
    {
        return ['Manila - Baguio', 'Cebu - Davao'];
    }

    private function queueActivityTypes(): array
    {
        return ['Boarding', 'Departure', 'Arrival', 'Queue Update', 'Delay'];
    }

    private function queueStatuses(): array
    {
        return ['Waiting', 'Boarding', 'Departed', 'Cancelled'];
    }

    // Display New Queue Activity page
    public function createQueueActivity()
    {
        return view('pages.reports.queue-activity-form', [
            'vehicles'      => $this->queueVehicles(),
            'routes'        => $this->queueRoutes(),
            'activityTypes' => $this->queueActivityTypes(),
            'statuses'      => $this->queueStatuses(),
        ]);
    }

        // Display the Queue Activity list page
        // Display the Queue Activity list page
    public function queueActivity()
    {
        // Sample data (replace with your database query later)
        $activities = [
            ['plate_no' => 'TC-001', 'route' => 'Manila - Baguio', 'activity' => 'Boarding',     'date' => '2026-11-02', 'time' => '09:00 AM', 'passengers' => 40, 'capacity' => 45, 'status' => 'Boarding'],
            ['plate_no' => 'TC-002', 'route' => 'Manila - Baguio', 'activity' => 'Departure',    'date' => '2026-11-02', 'time' => '10:30 AM', 'passengers' => 45, 'capacity' => 45, 'status' => 'Departed'],
            ['plate_no' => 'TC-003', 'route' => 'Cebu - Davao',    'activity' => 'Queue Update', 'date' => '2026-11-02', 'time' => '11:15 AM', 'passengers' => 12, 'capacity' => 50, 'status' => 'Waiting'],
            ['plate_no' => 'TC-004', 'route' => 'Cebu - Davao',    'activity' => 'Delay',        'date' => '2026-11-02', 'time' => '01:00 PM', 'passengers' => 20, 'capacity' => 50, 'status' => 'Cancelled'],
        ];

        return view('pages.reports.queue-activity', [
            'activities'    => $activities,
            'routes'        => $this->queueRoutes(),
            'activityTypes' => $this->queueActivityTypes(),
            'statuses'      => $this->queueStatuses(),
        ]);
    }

    // Save the activity
    public function storeQueueActivity(Request $request)
    {
        $data = $request->validate([
            'plate_no'        => 'required|in:' . implode(',', array_column($this->queueVehicles(), 'plate_no')),
            'route'           => 'required|in:' . implode(',', $this->queueRoutes()),
            'activity_type'   => 'required|in:' . implode(',', $this->queueActivityTypes()),
            'date'            => 'required|date',
            'time'            => 'required',
            'queue_capacity'  => 'required|integer|min:1',
            'passenger_count' => 'required|integer|min:0|lte:queue_capacity',
            'status'          => 'required|in:' . implode(',', $this->queueStatuses()),
            'remarks'         => 'nullable|string|max:500',
        ], [
            'plate_no.required'        => 'Please select a vehicle.',
            'route.required'           => 'Please select a route.',
            'activity_type.required'   => 'Please select an activity type.',
            'status.required'          => 'Please select a status.',
            'passenger_count.lte'      => 'Passenger count must not exceed vehicle capacity.',
        ]);

        // TODO: save to your database, e.g. QueueActivity::create($data);

        $listUrl = \Illuminate\Support\Facades\Route::has('reports.queue-activity.index')
            ? route('reports.queue-activity.index')
            : route('reports.queue-activity.create');

        return redirect($listUrl)->with('success', 'Queue activity saved successfully.');
    }

        // Sample trip data (replace with your database query later)
    private function tripData(): array
    {
        return [
            ['trip_no' => 'TRP-001', 'route' => 'Manila - Baguio', 'plate_no' => 'TC-001', 'driver' => 'Driver A', 'date' => '2026-11-01', 'departure' => '06:00 AM', 'arrival' => '12:00 PM', 'status' => 'Completed'],
            ['trip_no' => 'TRP-002', 'route' => 'Manila - Baguio', 'plate_no' => 'TC-002', 'driver' => 'Driver B', 'date' => '2026-11-01', 'departure' => '08:00 AM', 'arrival' => '02:00 PM', 'status' => 'Completed'],
            ['trip_no' => 'TRP-003', 'route' => 'Cebu - Davao',    'plate_no' => 'TC-003', 'driver' => 'Driver C', 'date' => '2026-11-02', 'departure' => '09:00 AM', 'arrival' => '05:00 PM', 'status' => 'Pending'],
            ['trip_no' => 'TRP-004', 'route' => 'Cebu - Davao',    'plate_no' => 'TC-004', 'driver' => 'Driver D', 'date' => '2026-11-02', 'departure' => '10:00 AM', 'arrival' => '06:00 PM', 'status' => 'Ongoing'],
            ['trip_no' => 'TRP-005', 'route' => 'Manila - Baguio', 'plate_no' => 'TC-005', 'driver' => 'Driver E', 'date' => '2026-11-03', 'departure' => '07:00 AM', 'arrival' => '01:00 PM', 'status' => 'Cancelled'],
            ['trip_no' => 'TRP-006', 'route' => 'Cebu - Davao',    'plate_no' => 'TC-006', 'driver' => 'Driver F', 'date' => '2026-11-03', 'departure' => '01:00 PM', 'arrival' => '09:00 PM', 'status' => 'Pending'],
        ];
    }

    private function tripColumns(): array
    {
        return [
            'trip_no'   => 'Trip No.',
            'route'     => 'Route',
            'plate_no'  => 'Plate No.',
            'driver'    => 'Driver',
            'departure' => 'Departure',
            'arrival'   => 'Arrival',
            'status'    => 'Status',
        ];
    }

    // Display Export Trip Logs page
    public function exportTripLogs()
    {
        $trips = $this->tripData();

        return view('pages.reports.export-trip-logs', [
            'trips'    => $trips,
            'columns'  => $this->tripColumns(),
            'routes'   => array_values(array_unique(array_column($trips, 'route'))),
            'statuses' => ['Completed', 'Pending', 'Ongoing', 'Cancelled'],
        ]);
    }

    // Download the export file
    public function downloadTripLogs(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'route'      => 'nullable|string',
            'status'     => 'nullable|string',
            'format'     => 'required|in:csv,excel,pdf',
            'columns'    => 'required|array|min:1',
            'columns.*'  => 'in:trip_no,route,plate_no,driver,departure,arrival,status',
        ], [
            'columns.required' => 'Please select at least one column to include.',
        ]);

        // Apply filters
        $rows = array_filter($this->tripData(), function ($t) use ($request) {
            if ($request->filled('start_date') && $t['date'] < $request->start_date) return false;
            if ($request->filled('end_date') && $t['date'] > $request->end_date) return false;
            if ($request->filled('route') && $t['route'] !== $request->route) return false;
            if ($request->filled('status') && $t['status'] !== $request->status) return false;
            return true;
        });

        $allColumns = $this->tripColumns();
        $selected   = array_intersect_key($allColumns, array_flip($request->columns));
        $filename   = 'trip-logs-' . date('Ymd-His');

        // CSV
        if ($request->format === 'csv') {
            return response()->streamDownload(function () use ($rows, $selected) {
                $out = fopen('php://output', 'w');
                fputcsv($out, array_values($selected));
                foreach ($rows as $row) {
                    fputcsv($out, array_map(fn ($key) => $row[$key], array_keys($selected)));
                }
                fclose($out);
            }, $filename . '.csv', ['Content-Type' => 'text/csv']);
        }

        // Excel (HTML table that Excel opens, no package needed)
        if ($request->format === 'excel') {
            $html = view('pages.reports.trip-logs-table', ['rows' => $rows, 'selected' => $selected])->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
            ]);
        }

        // PDF (printable page, choose "Save as PDF" in the print dialog)
        return view('pages.reports.trip-logs-print', ['rows' => $rows, 'selected' => $selected]);
    }
}
