<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\SalesRecord;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\Vehicle;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const VOID_STATUSES = ['cancelled', 'canceled', 'refunded', 'rejected'];

    public function index()
    {
        $uid   = auth()->id();
        $today = today();

        $todayTrips = fn () => Trip::where('user_id', $uid)->whereDate('trip_date', $today);

        // NOTE: adjust the Staff model/namespace if yours is named differently.
        $staffCount = class_exists(\App\Models\Staff::class)
            ? \App\Models\Staff::where('user_id', $uid)->count()
            : 0;

        $stats = [
            'vehicles'    => Vehicle::owned()->count(),
            'routes'      => Trip::where('user_id', $uid)->distinct()->count('route'),
            'staff'       => $staffCount,
            'trips_today' => $todayTrips()->where('status', '!=', 'cancelled')->count(),
        ];

        // Upcoming trips (today, not cancelled), first 5 by departure time
        $trips = $todayTrips()
            ->where('status', '!=', 'cancelled')
            ->with('vehicle')
            ->orderBy('departure_time')
            ->limit(5)
            ->get();

        // ---- Sales overview: Mon–Sun of the current week ----
        $start = $today->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $end   = $start->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

        // 1) Manual sales records
        $recordSales = SalesRecord::owned()
            ->where('type', 'ticket_sales')
            ->whereBetween('recorded_at', [$start, $end])
            ->get()
            ->groupBy(fn ($r) => Carbon::parse($r->recorded_at)->toDateString())
            ->map(fn ($rows) => (float) $rows->sum('amount'));

        // 2) Online bookings (tickets) on this company's vehicles
        $ticketSales = Ticket::with('trip')
            ->whereHas('trip.vehicle', fn ($v) => $v->where('user_id', $uid))
            ->where(fn ($w) => $w->whereNull('status')->orWhereNotIn('status', self::VOID_STATUSES))
            ->where(function ($w) use ($start, $end) {
                $w->whereBetween('issued_at', [$start, $end])
                  ->orWhere(fn ($x) => $x->whereNull('issued_at')->whereBetween('created_at', [$start, $end]));
            })
            ->get()
            ->groupBy(fn ($t) => Carbon::parse($t->issued_at ?? $t->created_at)->toDateString())
            ->map(fn ($rows) => (float) $rows->sum(fn ($t) => $t->amount ?? $t->trip?->fare ?? 0));

        $weekly = ['labels' => [], 'values' => []];
        for ($i = 0; $i < 7; $i++) {
            $key = $start->copy()->addDays($i)->toDateString();
            $weekly['labels'][] = $start->copy()->addDays($i)->format('D');
            $weekly['values'][] = ($recordSales[$key] ?? 0) + ($ticketSales[$key] ?? 0);
        }

        return view('company.dashboard', compact('stats', 'trips', 'weekly'));
    }
}