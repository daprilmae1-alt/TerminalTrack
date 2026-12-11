<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Trip;

class TripController extends Controller
{
    public function index()
    {
        $today = Trip::with('route')->whereDate('departure_at', today())->orderBy('departure_at')->get();
        $byStatus = $today->countBy('status');

        return view('user.trips', [
            'trips' => $today->take(8),
            'total' => $today->count(),
            'completed' => $byStatus['Completed'] ?? 0,
            'ongoing' => $byStatus['Ongoing'] ?? 0,
            'delayed' => $byStatus['Delayed'] ?? 0,
            'statusChart' => $byStatus->all(),
        ]);
    }
}
