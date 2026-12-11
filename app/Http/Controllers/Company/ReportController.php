<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\SalesRecord;
use App\Models\TerminalRoute;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /** Report periods: key => [label, max days allowed in one report] */
    private const PERIODS = [
        'daily'   => ['Daily',   92],
        'weekly'  => ['Weekly',  371],
        'monthly' => ['Monthly', 1100],
        'yearly'  => ['Yearly',  3700],
    ];

    /** Ticket statuses that should NOT count as a sale. */
    private const VOID_STATUSES = ['cancelled', 'canceled', 'refunded', 'rejected'];

    /** All routes of the logged-in company. */
    private function routes(Request $request)
    {
        return TerminalRoute::where('user_id', $request->user()->id)
            ->orderBy('origin')
            ->orderBy('destination')
            ->get();
    }

    /** Snap a date to the start of its period. */
    private function startOf(Carbon $d, string $period): Carbon
    {
        return match ($period) {
            'weekly'  => $d->copy()->startOfWeek(),
            'monthly' => $d->copy()->startOfMonth(),
            'yearly'  => $d->copy()->startOfYear(),
            default   => $d->copy()->startOfDay(),
        };
    }

    /** Snap a date to the last day of its period. */
    private function endOf(Carbon $d, string $period): Carbon
    {
        return match ($period) {
            'weekly'  => $d->copy()->endOfWeek()->startOfDay(),
            'monthly' => $d->copy()->endOfMonth()->startOfDay(),
            'yearly'  => $d->copy()->endOfYear()->startOfDay(),
            default   => $d->copy()->startOfDay(),
        };
    }

    /** Grouping key of a date for the selected period. */
    private function keyOf(Carbon $d, string $period): string
    {
        return match ($period) {
            'weekly'  => $d->copy()->startOfWeek()->toDateString(),
            'monthly' => $d->format('Y-m'),
            'yearly'  => $d->format('Y'),
            default   => $d->toDateString(),
        };
    }

    /** Row label for a period that starts on $d. */
    private function labelOf(Carbon $d, string $period): string
    {
        return match ($period) {
            'weekly'  => $d->format('M j') . ' – ' . $d->copy()->endOfWeek()->format('M j, Y'),
            'monthly' => $d->format('F Y'),
            'yearly'  => $d->format('Y'),
            default   => $d->format('M j, Y'),
        };
    }

    /** Read + validate the filters (period, route, from, to). */
    private function filters(Request $request): array
    {
        $uid = $request->user()->id;

        $v = $request->validate([
            'type'   => ['nullable', Rule::in(['sales'])],
            'period' => ['nullable', Rule::in(array_keys(self::PERIODS))],
            'route'  => ['nullable', Rule::exists('terminal_routes', 'id')->where('user_id', $uid)],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $period = $v['period'] ?? 'daily';

        $to = !empty($v['to']) ? Carbon::parse($v['to'])->startOfDay() : today();

        if (!empty($v['from'])) {
            $from = Carbon::parse($v['from'])->startOfDay();
        } else {
            // Default range per period
            $from = match ($period) {
                'weekly'  => $to->copy()->startOfWeek()->subWeeks(7),    // last 8 weeks
                'monthly' => $to->copy()->startOfMonth()->subMonths(11), // last 12 months
                'yearly'  => $to->copy()->startOfYear()->subYears(4),    // last 5 years
                default   => $to->copy()->subDays(6),                    // last 7 days
            };
        }

        if ($from->gt($to)) {
            $to = $from->copy();
        }

        // Align to whole periods (e.g. full weeks / months / years)
        $from = $this->startOf($from, $period);
        $to   = $this->endOf($to, $period);

        $maxDays = self::PERIODS[$period][1];
        if ($from->diffInDays($to, true) > $maxDays) {
            $from = $this->startOf($to->copy()->subDays($maxDays), $period);
        }

        return [$from, $to, $v['route'] ?? null, $period];
    }

    /** Passenger bookings (tickets) on this company's vehicles: [date, trip_id, amount]. */
    private function tickets(int $uid, Carbon $from, Carbon $to, ?TerminalRoute $route)
    {
        $start = $from->copy()->startOfDay();
        $end   = $to->copy()->endOfDay();

        $q = Ticket::query()
            ->with('trip')
            ->whereHas('trip.vehicle', fn ($v) => $v->where('user_id', $uid))
            ->where(function ($w) use ($start, $end) {
                $w->whereBetween('issued_at', [$start, $end])
                  ->orWhere(fn ($x) => $x->whereNull('issued_at')->whereBetween('created_at', [$start, $end]));
            });

        if (Schema::hasColumn('tickets', 'status')) {
            $q->where(fn ($w) => $w->whereNull('status')->orWhereNotIn('status', self::VOID_STATUSES));
        }

        if ($route) {
            $q->whereHas('trip', function ($t) use ($route) {
                if (Schema::hasColumn('trips', 'terminal_route_id')) {
                    $t->where('terminal_route_id', $route->id);
                } else {
                    $t->whereIn('route', [
                        $route->origin . ' – ' . $route->destination,
                        $route->origin . ' - ' . $route->destination,
                        $route->destination,
                    ]);
                }
            });
        }

        return $q->get()->map(fn ($t) => [
            'date'    => Carbon::parse($t->issued_at ?? $t->created_at),
            'trip_id' => $t->trip_id,
            'amount'  => (float) ($t->amount ?? $t->trip?->fare ?? 0),
        ]);
    }

    /** Build one row per period + the totals for the selected filters. */
    private function build(Request $request): array
    {
        [$from, $to, $routeId, $period] = $this->filters($request);
        $uid   = $request->user()->id;
        $route = $routeId ? TerminalRoute::where('user_id', $uid)->find($routeId) : null;

        // 1) Manual records (sales_records)
        $records = SalesRecord::owned()
            ->whereBetween('recorded_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->when($routeId, fn ($q) => $q->where('terminal_route_id', $routeId))
            ->get(['type', 'amount', 'quantity', 'recorded_at'])
            ->groupBy(fn ($r) => $this->keyOf(Carbon::parse($r->recorded_at), $period));

        // 2) Passenger bookings (tickets)
        $tickets = $this->tickets($uid, $from, $to, $route)
            ->groupBy(fn ($t) => $this->keyOf($t['date'], $period));

        $rows = [];
        for ($d = $from->copy(); $d->lte($to); ) {
            $key   = $this->keyOf($d, $period);
            $day   = $records->get($key, collect());
            $sales = $day->where('type', 'ticket_sales');
            $fees  = $day->where('type', 'fees');
            $tix   = $tickets->get($key, collect());

            $rows[] = [
                'date'       => $d->copy(),
                'label'      => $this->labelOf($d, $period),
                'trips'      => $sales->count() + $tix->pluck('trip_id')->filter()->unique()->count(),
                'passengers' => (int) $sales->sum('quantity') + $tix->count(),
                'fees'       => (float) $fees->sum('amount'),
                'sales'      => (float) $sales->sum('amount') + (float) $tix->sum('amount'),
            ];

            match ($period) {
                'weekly'  => $d->addWeek(),
                'monthly' => $d->addMonthNoOverflow(),
                'yearly'  => $d->addYear(),
                default   => $d->addDay(),
            };
        }

        $totals = [
            'trips'      => array_sum(array_column($rows, 'trips')),
            'passengers' => array_sum(array_column($rows, 'passengers')),
            'fees'       => array_sum(array_column($rows, 'fees')),
            'sales'      => array_sum(array_column($rows, 'sales')),
        ];

        $routeLabel = $route
            ? $route->origin . ($route->destination ? ' – ' . $route->destination : '')
            : 'All Routes';

        $periods     = array_map(fn ($p) => $p[0], self::PERIODS);
        $periodLabel = $periods[$period];

        return compact('from', 'to', 'routeId', 'routeLabel', 'rows', 'totals', 'period', 'periods', 'periodLabel');
    }

    // ---------- Reports overview page (company.reports.index) ----------
    public function index(Request $request)
    {
        $data           = $this->build($request);
        $data['routes'] = $this->routes($request);
        $data['max']    = max(array_column($data['rows'], 'sales') ?: [0]);

        return view('company.reports.index', $data);
    }

    // ---------- Sales Report page (company.reports.sales) ----------
    public function sales(Request $request)
    {
        $data           = $this->build($request);
        $data['routes'] = $this->routes($request);

        return view('company.reports.sales', $data);
    }

    // ---------- Sales Report: print (company.reports.sales.print) ----------
    public function print(Request $request)
    {
        return view('company.reports.print', $this->build($request));
    }

    // ---------- Sales Report: CSV export (company.reports.sales.export) ----------
    public function export(Request $request)
    {
        $d    = $this->build($request);
        $name = 'sales-report-' . $d['period'] . '-' . $d['from']->format('Ymd') . '-' . $d['to']->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly

            fputcsv($out, ['#', $d['periodLabel'] . ' Period', 'Trips', 'Passengers', 'Terminal Fees', 'Total Sales']);

            foreach ($d['rows'] as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['label'],
                    $r['trips'],
                    $r['passengers'],
                    number_format($r['fees'], 2, '.', ''),
                    number_format($r['sales'], 2, '.', ''),
                ]);
            }

            fputcsv($out, [
                '', 'Total',
                $d['totals']['trips'],
                $d['totals']['passengers'],
                number_format($d['totals']['fees'], 2, '.', ''),
                number_format($d['totals']['sales'], 2, '.', ''),
            ]);

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}