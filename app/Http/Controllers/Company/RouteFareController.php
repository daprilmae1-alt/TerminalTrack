<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\RouteFare;
use App\Models\RouteStop;
use App\Models\TerminalRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteFareController extends Controller
{
    private const TYPES    = ['Bus', 'Van', 'Minibus'];
    private const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    // ---------- Add Fare page (company.routes.index) ----------
    public function index(Request $request)
    {
        $routes = TerminalRoute::owned()->orderBy('origin')->orderBy('destination')->get();

        $type  = in_array($request->query('type'), self::TYPES, true) ? $request->query('type') : self::TYPES[0];
        $route = $routes->firstWhere('id', (int) $request->query('route')) ?? $routes->first();

        $stops = collect();
        if ($route) {
            $stops = $route->stops()
                ->with(['fares' => fn ($q) => $q->where('vehicle_type', $type)])
                ->get();
        }

        return view('company.routes.index', [
            'routes' => $routes,
            'route'  => $route,
            'types'  => self::TYPES,
            'type'   => $type,
            'stops'  => $stops,
        ]);
    }

    // ---------- Add Route page (company.routes.create) ----------
    public function create()
    {
        return view('company.routes.create', ['statuses' => self::STATUSES]);
    }

    // ---------- Save new route + stops (company.routes.store) ----------
    public function store(Request $request)
    {
        $data = $request->validate([
            'origin'      => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'stops'       => ['nullable', 'string', 'max:2000'],
            'distance_km' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'status'      => ['nullable', Rule::in(array_keys(self::STATUSES))],
        ], [], ['distance_km' => 'distance']);

        $route = TerminalRoute::create(array_filter([
            'user_id'     => auth()->id(),
            'origin'      => $data['origin'],
            'destination' => $data['destination'],
            'distance_km' => $data['distance_km'] ?? null,
            'status'      => $data['status'] ?? 'active',
        ], fn ($v) => $v !== null));

        $names = collect(preg_split('/\r\n|\r|\n/', (string) ($data['stops'] ?? '')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values();

        $all = collect([$data['origin']])->merge($names)->push($data['destination']);

        foreach ($all as $i => $stopName) {
            RouteStop::create([
                'terminal_route_id' => $route->id,
                'name'              => $stopName,
                'position'          => $i,
            ]);
        }

        // Go straight to the Add Fare page for the new route
        return redirect()->route('company.routes.index', ['route' => $route->id])
            ->with('success', 'Route saved. You can now set the fares for each stop.');
    }

    // ---------- Save fares (company.routes.fares) ----------
    public function fares(Request $request, $id)
    {
        $route = TerminalRoute::owned()->findOrFail($id);

        $request->validate([
            'type'     => ['required', 'in:' . implode(',', self::TYPES)],
            'fares'    => ['nullable', 'array'],
            'fares.*'  => ['nullable', 'numeric', 'min:0'],
        ]);

        $stopIds = $route->stops()->pluck('id')->all();

        foreach ((array) $request->input('fares', []) as $stopId => $amount) {
            if (! in_array((int) $stopId, $stopIds, true)) {
                continue;
            }

            RouteFare::updateOrCreate(
                ['route_stop_id' => $stopId, 'vehicle_type' => $request->input('type')],
                ['amount' => $amount === '' ? null : $amount]
            );
        }

        return redirect()
            ->route('company.routes.index', ['route' => $route->id, 'type' => $request->input('type')])
            ->with('success', 'Fares saved.');
    }

    // ---------- Fare List page (company.routes.fare-list) ----------
    public function fareList(Request $request)
    {
        $routes = TerminalRoute::owned()->orderBy('origin')->orderBy('destination')->get();

        $routeId = (string) $request->query('route', 'all');
        $type    = in_array($request->query('type'), self::TYPES, true) ? $request->query('type') : 'all';

        $shown = $routeId === 'all' ? $routes : $routes->where('id', (int) $routeId)->values();
        if ($shown->isEmpty()) {
            $routeId = 'all';
            $shown   = $routes;
        }
        $shown->load('stops.fares');

        return view('company.routes.fare_list', [
            'routes'   => $routes,
            'shown'    => $shown,
            'routeId'  => $routeId,
            'type'     => $type,
            'allTypes' => self::TYPES,
            'types'    => $type === 'all' ? self::TYPES : [$type],
        ]);
    }

    // ---------- View full fares of one route (company.routes.fare-show) ----------
    public function fareShow($id)
    {
        $r = TerminalRoute::owned()->with('stops.fares')->findOrFail($id);

        return view('company.routes.fare-show', [
            'r'     => $r,
            'types' => self::TYPES,
        ]);
    }
}