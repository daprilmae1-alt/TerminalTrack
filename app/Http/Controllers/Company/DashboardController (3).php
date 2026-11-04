<?php

namespace App\Http\Controllers\Company;

use App\Models\Trip;

class DashboardController extends BaseController
{
    public function index()
    {
        $c = $this->company();
        $trips = Trip::with('route', 'vehicle')->where('company_id', $c->id)
            ->whereDate('departure_at', today())->orderBy('departure_at')->get();

        return view('company.dashboard', [
            'standby' => $trips->where('boarding_status', 'Standby')->count(),
            'tripsToday' => $trips->count(),
            'ticketsToday' => $c->ticketsSoldOn(today()),
            'feesOwed' => $c->feesOwed(),
            'trips' => $trips,
        ]);
    }
}
