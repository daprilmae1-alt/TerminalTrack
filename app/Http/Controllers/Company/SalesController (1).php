<?php

namespace App\Http\Controllers\Company;

use App\Models\{BusRoute, Transaction};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalesController extends BaseController
{
    public function index()
    {
        $c = $this->company();
        $sales = $c->salesOn(today());
        $fees = $c->feesOn(today());
        $tickets = $c->ticketsSoldOn(today());
        $ySales = $c->salesOn(today()->subDay());
        $yFees = $c->feesOn(today()->subDay());

        return view('company.sales', [
            'sales' => $sales, 'fees' => $fees, 'net' => $sales - $fees, 'tickets' => $tickets,
            'salesNote' => $this->delta($sales, $ySales), 'feesNote' => $this->delta($fees, $yFees),
            'ticketsNote' => $this->delta($tickets, $c->ticketsSoldOn(today()->subDay())),
            'netNote' => $this->delta($sales - $fees, $ySales - $yFees),
            'transactions' => $c->transactions()->with('route', 'vehicle')->latest('occurred_at')->limit(8)->get(),
            'routes' => BusRoute::where('status', 'Active')->orderBy('name')->get(),
            'vehicles' => $c->vehicles()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $c = $this->company();
        $data = $request->validate([
            'occurred_at' => 'required|date',
            'bus_route_id' => 'required|exists:bus_routes,id',
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where('company_id', $c->id)],
            'type' => 'required|in:Ticket Sales,Fees',
            'amount' => 'required|numeric|min:0.01|max:9999999',
        ]);

        // Ticket sales are income (done); terminal fees stay "Pending" = owed until the admin settles them.
        $c->transactions()->create($data + ['status' => $data['type'] === 'Fees' ? 'Pending' : 'Completed']);

        return back()->with('ok', 'Record saved.');
    }

    /** "↑ 12% vs. yesterday" (null when yesterday had nothing to compare to). */
    private function delta(float|int $now, float|int $before): ?string
    {
        if ($before == 0) {
            return null;
        }
        $pct = round(($now - $before) / abs($before) * 100);

        return ($pct >= 0 ? '↑ ' : '↓ ') . abs($pct) . '% vs. yesterday';
    }
}
