<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Ticket;
use App\Models\Trip;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $today = now()->startOfDay();

        $stats = [
            'trips_today'  => Trip::whereDate('trip_date', $today)->where('status', '!=', 'cancelled')->count(),
            'bookings'     => $user->tickets()->count(),
            'routes' => \App\Models\TerminalRoute::count(),
            'complaints'   => $user->complaints()->whereIn('status', ['open', 'pending'])->count(),
        ];

        $upcoming = Trip::with('vehicle')
            ->whereNotIn('status', ['cancelled', 'departed'])
            ->whereDate('trip_date', '>=', $today)
            ->orderBy('trip_date')->orderBy('departure_time')
            ->limit(5)->get();

        // Terminal-wide daily bookings for the last 5 days (chart)
        $days = collect(range(4, 0))->map(function ($i) {
            $d = now()->subDays($i)->startOfDay();
            return ['label' => $d->format('M j'), 'count' => Ticket::whereDate('issued_at', $d)->where('status', '!=', 'cancelled')->count()];
        });

        $recent = $user->tickets()->latest('issued_at')->limit(3)->get();

        return view('user.dashboard', compact('stats', 'upcoming', 'days', 'recent'));
    }
}
