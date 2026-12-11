<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Trip;

class TripController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $base  = fn () => Trip::with('vehicle')->whereDate('trip_date', $today);

        $trips = $base()->orderBy('departure_time')->get();

        $isDelayed = fn ($t) => $t->status === 'pending' && $t->departure_time < now()->format('H:i:s');

        $stats = [
            'total'     => $trips->count(),
            'completed' => $trips->where('status', 'departed')->count(),
            'ongoing'   => $trips->whereIn('status', ['on_trip', 'loading', 'on_queue', 'active'])->count(),
            'delayed'   => $trips->filter($isDelayed)->count(),
        ];

        $recent = Trip::with('vehicle')
            ->whereDate('trip_date', now()->toDateString())   
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('departure_time')
            ->limit(5)
            ->get();

        return view('user.trips', compact('trips', 'stats', 'recent'));
    }
}
