<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\BusRoute;

class BusRouteController extends Controller
{
    public function index()
    {
        $routes = BusRoute::withCount('bookings')->orderBy('id')->get();

        return view('user.routes', [
            'routes' => $routes,
            'total' => $routes->count(),
            'active' => $routes->where('status', 'Active')->count(),
            'inactive' => $routes->where('status', 'Inactive')->count(),
            'stops' => $routes->sum('stops'),
            'maxBookings' => max($routes->max('bookings_count'), 1),
        ]);
    }
}
