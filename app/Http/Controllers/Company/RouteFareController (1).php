<?php

namespace App\Http\Controllers\Company;

use App\Models\{BusRoute, Fare, RouteStop, Vehicle};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RouteFareController extends BaseController
{
    public function index(Request $request)
    {
        $routes = BusRoute::orderBy('name')->get();
        $route = $routes->firstWhere('id', (int) $request->query('route')) ?? $routes->first();
        $type = in_array($request->query('type'), array_keys(Vehicle::TYPES)) ? $request->query('type') : 'Bus';

        $stops = $route ? $route->stopList()->get() : collect();
        $fares = $route ? Fare::where('company_id', $this->company()->id)->where('vehicle_type', $type)
            ->whereIn('route_stop_id', $stops->pluck('id'))->pluck('amount', 'route_stop_id') : collect();

        return view('company.routes', compact('routes', 'route', 'type', 'stops', 'fares'));
    }

    /** "Add new route": creates the route plus its stop list (origin → stops → destination). */
    public function storeRoute(Request $request)
    {
        $data = $request->validate([
            'origin' => 'required|string|max:60',
            'destination' => 'required|string|max:60|different:origin',
            'distance_km' => 'required|integer|min:1|max:5000',
            'stops' => 'nullable|string|max:500',                 // comma separated, in order
        ]);

        $middle = collect(explode(',', (string) $data['stops']))->map(fn ($s) => trim($s))->filter()->values();
        $names = collect([$data['origin']])->merge($middle)->push($data['destination'])->values();

        $route = DB::transaction(function () use ($data, $names) {
            $route = BusRoute::create([
                'name' => "{$data['origin']} → {$data['destination']}", 'origin' => $data['origin'],
                'destination' => $data['destination'], 'distance_km' => $data['distance_km'],
                'stops' => $names->count(), 'status' => 'Active', 'company_id' => $this->company()->id,
            ]);
            foreach ($names as $i => $n) {
                $route->stopList()->create(['name' => $n, 'sort' => $i]);
            }
            return $route;
        });

        return redirect()->route('company.routes.index', ['route' => $route->id])->with('ok', "Route {$route->name} added. Now set its fares.");
    }

    public function saveFares(Request $request)
    {
        $data = $request->validate([
            'bus_route_id' => 'required|exists:bus_routes,id',
            'vehicle_type' => ['required', Rule::in(array_keys(Vehicle::TYPES))],
            'fares' => 'required|array',
            'fares.*' => 'nullable|numeric|min:0|max:99999',
        ]);

        // only stops that really belong to the chosen route
        $valid = RouteStop::where('bus_route_id', $data['bus_route_id'])->where('sort', '>', 0)->pluck('id')->all();
        foreach ($data['fares'] as $stopId => $amount) {
            if (! in_array((int) $stopId, $valid, true)) {
                continue;
            }
            Fare::updateOrCreate(
                ['company_id' => $this->company()->id, 'route_stop_id' => $stopId, 'vehicle_type' => $data['vehicle_type']],
                ['amount' => $amount ?? 0],
            );
        }

        return redirect()->route('company.routes.index', ['route' => $data['bus_route_id'], 'type' => $data['vehicle_type']])->with('ok', 'Fares saved.');
    }
}
