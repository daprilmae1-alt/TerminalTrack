<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\TerminalRoute;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StandbyController extends Controller
{
    /** Standby & Boarding page: the loading queue (one route or all routes). */
    public function index(Request $request)
    {
        $uid    = $request->user()->id;
        $routes = TerminalRoute::owned()->orderBy('origin')->orderBy('destination')->get();

        // ?route=all (default) or ?route={id}
        $selected = (string) $request->query('route', 'all');
        $route    = $selected === 'all' ? null : $routes->firstWhere('id', (int) $selected);
        if (!$route) {
            $selected = 'all';
        }

        $routeIds = $route ? [$route->id] : $routes->pluck('id')->all();

        $queue  = collect();
        $filled = collect();
        $crew   = collect();

        if (!empty($routeIds)) {
            // Units marked standby come first, in the order they were marked; the rest follow by departure time.
            $queue = Trip::with('vehicle')
                ->where('user_id', $uid)
                ->whereIn('terminal_route_id', $routeIds)
                ->whereDate('trip_date', today())
                ->whereIn('status', ['scheduled', 'standby', 'about_to_depart'])
                ->orderByRaw('standby_at IS NULL')
                ->orderBy('standby_at')
                ->orderBy('departure_time')
                ->get();

            $filled = Ticket::whereIn('trip_id', $queue->pluck('id'))
                ->where(fn ($q) => $q->whereNull('status')->orWhere('status', '!=', 'cancelled'))
                ->selectRaw('trip_id, count(*) as c')
                ->groupBy('trip_id')
                ->pluck('c', 'trip_id');

            $crew = Assignment::owned()->with('staff')->where('status', 'active')
                ->whereIn('vehicle_id', $queue->pluck('vehicle_id')->filter()->all())
                ->get()
                ->groupBy('vehicle_id');
        }

        $routeLabel = $route ? $route->name : 'All Routes';

        return view('company.standby', compact('routes', 'route', 'selected', 'routeLabel', 'queue', 'filled', 'crew'));
    }

    /** Schedule a Trip page: the form only. */
    public function create(Request $request)
    {
        $routes   = TerminalRoute::owned()->orderBy('origin')->get();
        $route    = $routes->firstWhere('id', (int) $request->query('route')) ?? $routes->first();
        $vehicles = Vehicle::owned()->where('status', 'active')->orderBy('name')->get();

        return view('company.schedule', compact('routes', 'route', 'vehicles'));
    }

    public function schedule(Request $request)
    {
        $uid  = $request->user()->id;
        $data = $request->validate([
            'vehicle_id'        => ['required', Rule::exists('vehicles', 'id')->where('user_id', $uid)],
            'terminal_route_id' => ['required', Rule::exists('terminal_routes', 'id')->where('user_id', $uid)],
            'trip_date'         => 'required|date',
            'departure_time'    => 'required|date_format:H:i',
        ]);

        $route = TerminalRoute::owned()->findOrFail($data['terminal_route_id']);

        (new Trip)->forceFill([
            'user_id'           => $uid,
            'vehicle_id'        => $data['vehicle_id'],
            'terminal_route_id' => $route->id,
            'route'             => $route->name,
            'trip_date'         => $data['trip_date'],
            'departure_time'    => $data['departure_time'] . ':00',
            'status'            => 'scheduled',
        ])->save();

        return redirect()->route('company.standby.index', ['route' => $route->id])->with('success', 'Trip scheduled.');
    }

    public function transition(Request $request, int $id)
    {
        $request->validate(['action' => 'required|in:standby,about_to_depart,departed']);

        $trip   = Trip::where('user_id', $request->user()->id)->findOrFail($id);
        $action = $request->input('action');

        $attrs = ['status' => $action];
        if ($action === 'standby') {
            $attrs['standby_at'] = now();   // queue position follows this time
        }
        $trip->forceFill($attrs)->save();

        return back()->with('success', 'Trip updated.');
    }

    public function manifest(Request $request, int $id)
    {
        $trip    = Trip::with('vehicle')->where('user_id', $request->user()->id)->findOrFail($id);
        $tickets = Ticket::where('trip_id', $trip->id)->orderBy('seat_no')->get();

        return view('company.manifest', compact('trip', 'tickets'));
    }
}