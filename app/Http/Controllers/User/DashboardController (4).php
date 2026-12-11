<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\{Booking, BusRoute, Complaint, Trip};

class DashboardController extends Controller
{
    public function index()
    {
        // Daily bookings for the last 6 days -> SVG polyline points
        $days = collect(range(5, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $counts = $days->map(fn ($d) => Booking::whereDate('created_at', $d)->count());
        $max = max($counts->max(), 1);
        $pts = $counts->map(fn ($c, $i) => [30 + $i * 76, 120 - ($c / $max) * 100])->values();

        return view('user.dashboard', [
            'tripsToday' => Trip::whereDate('departure_at', today())->count(),
            'totalBookings' => Booking::count(),
            'activeRoutes' => BusRoute::where('status', 'Active')->count(),
            'pendingComplaints' => Complaint::where('status', 'In Progress')->count(),
            'upcoming' => Trip::with('route')->where('departure_at', '>=', now())->orderBy('departure_at')->take(5)->get(),
            'recent' => Booking::with('user', 'trip.route')->latest()->take(3)->get(),
            'chart' => ['points' => $pts->map(fn ($p) => $p[0] . ',' . $p[1])->implode(' '), 'xy' => $pts,
                        'labels' => $days->map->format('M j'), 'counts' => $counts],
        ]);
    }
}
