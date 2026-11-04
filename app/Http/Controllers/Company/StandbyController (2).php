<?php

namespace App\Http\Controllers\Company;

use App\Models\{Booking, BusRoute, Trip};
use Illuminate\Http\Request;

class StandbyController extends BaseController
{
    /** Next step of the boarding flow: current status => [button label, next status]. */
    public const FLOW = [
        'Scheduled' => ['Mark standby', 'Standby'],
        'Standby' => ['About to depart', 'About to depart'],
        'About to depart' => ['Mark departed', 'Departed'],
    ];

    public function index(Request $request)
    {
        $c = $this->company();
        $today = fn () => Trip::where('company_id', $c->id)->whereDate('departure_at', today());

        // routes that have a trip today for this company
        $routes = BusRoute::whereIn('id', $today()->pluck('bus_route_id'))->orderBy('name')->get();
        $route = $routes->firstWhere('id', (int) $request->query('route')) ?? $routes->first();

        $queue = $route ? $today()->where('bus_route_id', $route->id)->where('boarding_status', '!=', 'Departed')
            ->with('vehicle.assignments.personnel')
            ->withCount(['bookings as filled' => fn ($q) => $q->where('status', '!=', 'Cancelled')])
            // queue position follows the time a unit was marked standby; unmarked units come after, by departure time
            ->orderByRaw('standby_at IS NULL')->orderBy('standby_at')->orderBy('departure_at')->get() : collect();

        $manifest = $route ? Booking::with('user', 'trip')->whereHas('trip', fn ($q) => $q->where('company_id', $c->id)
            ->where('bus_route_id', $route->id)->whereDate('departure_at', today()))
            ->where('status', '!=', 'Cancelled')->orderBy('trip_id')->orderBy('seat_no')->get() : collect();

        return view('company.standby', [
            'routes' => $routes, 'route' => $route, 'queue' => $queue, 'manifest' => $manifest, 'flow' => self::FLOW,
            'allRoutes' => BusRoute::where('status', 'Active')->orderBy('name')->get(),
            'vehicles' => $c->vehicles()->where('status', 'Active')->orderBy('name')->get(),
        ]);
    }

    /** Schedule a new trip for one of the company's vehicles. */
    public function storeTrip(Request $request)
    {
        $c = $this->company();
        $data = $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'vehicle_id' => ['required', \Illuminate\Validation\Rule::exists('vehicles', 'id')->where('company_id', $c->id)->where('status', 'Active')],
            'departure_at' => 'required|date|after:now',
        ]);

        $route = BusRoute::findOrFail($data['bus_route_id']);
        $vehicle = $c->vehicles()->findOrFail($data['vehicle_id']);
        $dep = \Illuminate\Support\Carbon::parse($data['departure_at']);

        $trip = Trip::create([
            'trip_no' => 'TRP-' . str_pad((string) ((Trip::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT),
            'bus_route_id' => $route->id, 'bus_no' => $vehicle->name, 'vehicle_id' => $vehicle->id, 'company_id' => $c->id,
            'departure_at' => $dep, 'arrival_at' => $dep->copy()->addMinutes((int) max(30, $route->distance_km / 50 * 60)),
            'status' => 'On Time', 'boarding_status' => 'Scheduled',
        ]);

        return redirect()->route('company.standby.index', ['route' => $route->id])->with('ok', "{$trip->trip_no} scheduled.");
    }

    /** Scheduled → Standby → About to depart → Departed. */
    public function advance(Trip $trip)
    {
        $this->own($trip);
        $step = self::FLOW[$trip->boarding_status] ?? null;
        abort_unless($step, 422, 'This unit has already departed.');

        $trip->boarding_status = $step[1];
        if ($step[1] === 'Standby') {
            $trip->standby_at = now();
        }
        if ($step[1] === 'Departed' && in_array($trip->status, ['On Time', 'Delayed'], true)) {
            $trip->status = 'Ongoing';          // passengers see the trip as ongoing
        }
        $trip->save();

        return back()->with('ok', "{$trip->unitName()}: {$step[1]}.");
    }

    /** Scan / type an e-ticket code and mark the passenger as boarded. */
    public function scan(Request $request)
    {
        $code = strtoupper(ltrim(trim($request->validate(['code' => 'required|string|max:30'])['code']), '#'));
        $booking = Booking::with('user', 'trip')->where('code', $code)
            ->whereHas('trip', fn ($q) => $q->where('company_id', $this->company()->id))->first();

        if (! $booking) {
            return back()->withErrors(['code' => "Ticket $code was not found for your company."]);
        }
        if ($booking->status === 'Cancelled') {
            return back()->withErrors(['code' => "Ticket $code was cancelled."]);
        }
        if ($booking->boarded_at) {
            return back()->withErrors(['code' => "Ticket $code already boarded at {$booking->boarded_at->format('h:i A')}."]);
        }

        $booking->update(['boarded_at' => now(), 'status' => 'Confirmed']);

        return back()->with('ok', "{$booking->user->name} boarded.")
            ->with('scan', "{$booking->user->name}, Seat {$booking->seat_no} — Boarded");
    }
}
