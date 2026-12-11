<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\TerminalRoute;
use App\Models\Trip;

class RouteController extends Controller
{
    /**
     * Passengers see every route registered by the companies (terminal_routes),
     * together with how many trips are scheduled on each.
     */
    public function index()
    {
        $today = now()->startOfDay();

        // Trips grouped by route name ("Origin – Destination")
        $trips = Trip::where('status', '!=', 'cancelled')
            ->whereDate('trip_date', today())
            ->get()
            ->groupBy('route');

        $routes = TerminalRoute::query()
            ->get()
            ->map(function ($r) use ($trips, $today) {
                $g = $trips->get($r->name, collect());

                return [
                    'name'     => $r->name,
                    'status'   => strtolower((string) $r->status) === 'inactive' ? 'Inactive' : 'Active',
                    'trips'    => $g->count(),
                    'upcoming' => $g->filter(fn ($t) => $t->trip_date >= $today)->count(),
                    'fare'     => $g->count() ? (float) $g->avg('fare') : null,
                ];
            })
            ->sortByDesc('trips')
            ->values();

        $stats = [
            'total'    => $routes->count(),
            'active'   => $routes->where('status', 'Active')->count(),
            'trips'    => $routes->sum('trips'),
            'inactive' => $routes->where('status', 'Inactive')->count(),
        ];

        return view('user.routes', compact('routes', 'stats'));
    }
}