<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Ticket;
use App\Models\Trip;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const VOID = ['cancelled', 'canceled', 'refunded'];

    private function day(Request $request): ?Carbon
    {
        if ($request->boolean('all')) return null;
        $v = trim((string) $request->query('date', ''));
        try { return $v !== '' ? Carbon::parse($v) : today(); } catch (\Throwable $e) { return today(); }
    }

    private function clock($t): string
    {
        return $t ? Carbon::parse($t)->format('h:i A') : '—';
    }

    private function drivers($trips): array
    {
        $crew = [];
        Assignment::with('staff')->where('status', 'active')
            ->whereIn('vehicle_id', $trips->pluck('vehicle_id')->filter()->unique())
            ->get()->each(function ($a) use (&$crew) {
                if ($a->staff && strtolower($a->staff->role) !== 'conductor') {
                    $crew[$a->vehicle_id] ??= $a->staff->name;
                }
            });

        return $crew;
    }

    private function saleRow(Ticket $t): array
    {
        return [
            'ticket'    => $t->ticket_no,
            'ticket_no' => $t->ticket_no,
            'route'     => $t->route,
            'passenger' => $t->passenger_name,
            'amount'    => (float) $t->amount,
            'method'    => $t->pay_method === 'gcash' ? 'GCash' : 'Cash',
            'date'      => optional($t->issued_at)->format('Y-m-d'),
        ];
    }

    private function salesRows(?Carbon $day = null, string $route = '', string $method = ''): array
    {
        return Ticket::query()
            ->whereNotIn('status', self::VOID)
            ->when($day, fn ($x) => $x->whereDate('issued_at', $day))
            ->when($route !== '', fn ($x) => $x->where('route', $route))
            ->latest('issued_at')->get()
            ->map(fn ($t) => $this->saleRow($t))
            ->when($method !== '', fn ($c) => $c->filter(fn ($r) => strtolower($r['method']) === strtolower($method)))
            ->values()->all();
    }

    private function ticketRoutes(): array
    {
        return Ticket::query()->distinct()->pluck('route')->filter()->values()->all();
    }

    private function tripRoutes(): array
    {
        return Trip::query()->distinct()->pluck('route')->filter()->values()->all();
    }

    private function tripRows($trips): array
    {
        $crew = $this->drivers($trips);

        return $trips->map(function ($t) use ($crew) {
            $no    = 'TRP-' . str_pad($t->id, 3, '0', STR_PAD_LEFT);
            $plate = optional($t->vehicle)->plate_no ?: '—';

            return [
                'trip'      => $no,
                'trip_no'   => $no,
                'route'     => $t->route,
                'plate'     => $plate,
                'plate_no'  => $plate,
                'driver'    => $crew[$t->vehicle_id] ?? '—',
                'date'      => optional($t->trip_date)->format('Y-m-d'),
                'departure' => $this->clock($t->departure_time),
                'arrival'   => '—',
                'status'    => Fmt::label($t->status),
            ];
        })->all();
    }

    public function tripLogs(Request $request)
    {
        $day   = $this->day($request);
        $q     = trim((string) $request->query('q', ''));
        $route = trim((string) $request->query('route', ''));

        $trips = Trip::with('vehicle')
            ->when($day, fn ($x) => $x->whereDate('trip_date', $day))
            ->when($route !== '', fn ($x) => $x->where('route', $route))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('id', 'like', "%{$q}%")
                ->orWhereHas('vehicle', fn ($v) => $v->where('plate_no', 'like', "%{$q}%"))))
            ->orderBy('departure_time')->get();

        return view('pages.reports.trip-logs', [
            'logs'   => $this->tripRows($trips),
            'routes' => $this->tripRoutes(),
        ]);
    }

    public function ticketSales(Request $request)
    {
        $day    = $this->day($request);
        $route  = trim((string) $request->query('route', ''));
        $method = trim((string) $request->query('method', ''));

        $all = Ticket::query()
            ->when($day, fn ($x) => $x->whereDate('issued_at', $day))
            ->when($route !== '', fn ($x) => $x->where('route', $route))
            ->get();

        [$void, $valid] = $all->partition(fn ($t) => in_array(strtolower((string) $t->status), self::VOID, true));

        $total = (float) $valid->sum('amount');
        $peso  = fn ($n) => '₱' . number_format($n, 2);

        return view('pages.reports.ticket-sales', [
            'sales'   => $this->salesRows($day, $route, $method),
            'summary' => [
                ['label' => 'Total Sales',  'value' => $peso($total), 'icon' => 'bi-credit-card-2-front', 'color' => 'blue'],
                ['label' => 'Tickets Sold', 'value' => number_format($valid->count()), 'icon' => 'bi-ticket-perforated', 'color' => 'blue'],
                ['label' => 'Refunds',      'value' => $peso((float) $void->sum('amount')), 'icon' => 'bi-arrow-counterclockwise', 'color' => 'pink'],
                ['label' => 'Net Revenue',  'value' => $peso($total), 'icon' => 'bi-wallet2', 'color' => 'green'],
            ],
            'routes'  => $this->ticketRoutes(),
            'methods' => ['Cash', 'GCash'],
        ]);
    }

    public function revenue(Request $request)
    {
        return view('pages.reports.revenue', [
            'sales'   => $this->salesRows(
                $this->day($request),
                trim((string) $request->query('route', '')),
                trim((string) $request->query('method', ''))
            ),
            'routes'  => $this->ticketRoutes(),
            'methods' => ['Cash', 'GCash'],
        ]);
    }

    public function exportRevenue()
    {
        return view('pages.reports.export-revenue', [
            'data'        => $this->salesRows(),
            'reportTypes' => ['Revenue Report'],
            'routes'      => $this->ticketRoutes(),
            'methods'     => ['Cash', 'GCash'],
        ]);
    }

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

        $rows = array_values(array_filter($this->salesRows(), function ($r) use ($request) {
            if ($request->filled('start_date') && $r['date'] < $request->input('start_date')) return false;
            if ($request->filled('end_date') && $r['date'] > $request->input('end_date')) return false;
            if ($request->filled('route') && $r['route'] !== $request->input('route')) return false;
            if ($request->filled('method') && $r['method'] !== $request->input('method')) return false;
            return true;
        }));

        $filename = 'revenue-report-' . date('Ymd-His');

        if ($request->input('format') === 'csv') {
            return response()->streamDownload(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, ['Ticket No.', 'Route', 'Passenger Name', 'Amount', 'Method', 'Date']);
                foreach ($rows as $r) {
                    fputcsv($out, [$r['ticket_no'], $r['route'], $r['passenger'], number_format($r['amount'], 2, '.', ''), $r['method'], $r['date']]);
                }
                fclose($out);
            }, $filename . '.csv', ['Content-Type' => 'text/csv']);
        }

        if ($request->input('format') === 'excel') {
            $html = '<meta charset="utf-8">' . view('pages.reports.revenue-table', ['rows' => $rows])->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
            ]);
        }

        return view('pages.reports.revenue-print', ['rows' => $rows]);
    }

    public function queueActivity(Request $request)
    {
        $day = $this->day($request);

        $trips = Trip::with('vehicle')
            ->when($day, fn ($x) => $x->whereDate('trip_date', $day))
            ->when($request->filled('route'), fn ($x) => $x->where('route', $request->input('route')))
            ->when($request->filled('q'), fn ($x) => $x->whereHas('vehicle', fn ($v) => $v->where('plate_no', 'like', '%' . $request->input('q') . '%')))
            ->orderBy('departure_time')->get();

        $filled = Ticket::whereIn('trip_id', $trips->pluck('id'))
            ->whereNotIn('status', self::VOID)
            ->selectRaw('trip_id, count(*) as c')->groupBy('trip_id')->pluck('c', 'trip_id');

        $activities = $trips->map(function ($t) use ($filled) {
            $v = $t->vehicle;

            return [
                'plate_no'   => optional($v)->plate_no ?: '—',
                'route'      => $t->route,
                'activity'   => Fmt::label($t->status),
                'date'       => optional($t->trip_date)->format('Y-m-d'),
                'time'       => $this->clock($t->departure_time),
                'passengers' => (int) ($filled[$t->id] ?? 0),
                'capacity'   => (int) ($v ? ($v->seats ?: $v->capacity) : 0),
                'status'     => Fmt::label($t->status),
            ];
        })->when($request->filled('status'), fn ($c) => $c->where('status', $request->input('status')))
          ->values()->all();

        return view('pages.reports.queue-activity', [
            'activities' => $activities,
            'routes'     => $this->tripRoutes(),
            'statuses'   => ['Scheduled', 'Standby', 'About To Depart', 'Departed', 'Cancelled'],
        ]);
    }

    private function tripColumns(): array
    {
        return [
            'trip_no' => 'Trip No.', 'route' => 'Route', 'plate_no' => 'Plate No.', 'driver' => 'Driver',
            'departure' => 'Departure', 'arrival' => 'Arrival', 'status' => 'Status',
        ];
    }

    private function allTripRows(): array
    {
        return $this->tripRows(Trip::with('vehicle')->orderBy('trip_date')->orderBy('departure_time')->get());
    }

    public function exportTripLogs()
    {
        $trips = $this->allTripRows();

        return view('pages.reports.export-trip-logs', [
            'trips'    => $trips,
            'columns'  => $this->tripColumns(),
            'routes'   => $this->tripRoutes(),
            'statuses' => array_values(array_unique(array_column($trips, 'status'))),
        ]);
    }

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

        $rows = array_filter($this->allTripRows(), function ($t) use ($request) {
            if ($request->filled('start_date') && $t['date'] < $request->input('start_date')) return false;
            if ($request->filled('end_date') && $t['date'] > $request->input('end_date')) return false;
            if ($request->filled('route') && $t['route'] !== $request->input('route')) return false;
            if ($request->filled('status') && $t['status'] !== $request->input('status')) return false;
            return true;
        });

        $selected = array_intersect_key($this->tripColumns(), array_flip($request->input('columns')));
        $filename = 'trip-logs-' . date('Ymd-His');

        if ($request->input('format') === 'csv') {
            return response()->streamDownload(function () use ($rows, $selected) {
                $out = fopen('php://output', 'w');
                fputcsv($out, array_values($selected));
                foreach ($rows as $row) {
                    fputcsv($out, array_map(fn ($key) => $row[$key], array_keys($selected)));
                }
                fclose($out);
            }, $filename . '.csv', ['Content-Type' => 'text/csv']);
        }

        if ($request->input('format') === 'excel') {
            $html = view('pages.reports.trip-logs-table', ['rows' => $rows, 'selected' => $selected])->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
            ]);
        }

        return view('pages.reports.trip-logs-print', ['rows' => $rows, 'selected' => $selected]);
    }
}