<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RouteController extends Controller
{
    private array $places = ['Manila', 'Baguio', 'Cebu', 'Davao', 'Iloilo', 'Bacolod', 'Tagum', 'La Union', 'Dagupan', 'Surigao', 'Butuan'];

    public function index()
    {
        $routes = [
            ['name' => 'Manila - Baguio',  'origin' => 'Manila', 'destination' => 'Baguio',   'distance' => '250 km', 'status' => 'Active'],
            ['name' => 'Cebu - Davao',     'origin' => 'Cebu',   'destination' => 'Davao',    'distance' => '600 km', 'status' => 'Active'],
            ['name' => 'Iloilo - Bacolod', 'origin' => 'Iloilo', 'destination' => 'Bacolod',  'distance' => '200 km', 'status' => 'Inactive'],
            ['name' => 'Davao - Tagum',    'origin' => 'Davao',  'destination' => 'Tagum',    'distance' => '55 km',  'status' => 'Active'],
            ['name' => 'Baguio - La Union','origin' => 'Baguio', 'destination' => 'La Union', 'distance' => '65 km',  'status' => 'Active'],
            ['name' => 'Manila - Dagupan', 'origin' => 'Manila', 'destination' => 'Dagupan',  'distance' => '200 km', 'status' => 'Active'],
        ];

        return view('pages.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('pages.routes.create', ['places' => $this->places]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'origin'      => ['required', 'string', 'different:destination'],
            'destination' => ['required', 'string'],
            'distance'    => ['required', 'numeric', 'min:0'],
            'duration'    => ['required', 'numeric', 'min:0'],
            'status'      => ['required', 'in:Active,Inactive'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        // TODO: Route::create($data);

        return redirect()->route('routes.index')->with('success', "Route \"{$data['name']}\" saved.");
    }

    public function stops()
    {
        $terminals = [
            ['name' => 'Baguio Terminal',  'location' => 'Baguio',  'capacity' => '50 buses', 'status' => 'Active'],
            ['name' => 'Cebu Terminal',    'location' => 'Cebu',    'capacity' => '60 buses', 'status' => 'Active'],
            ['name' => 'Davao Terminal',   'location' => 'Davao',   'capacity' => '40 buses', 'status' => 'Active'],
            ['name' => 'Iloilo Terminal',  'location' => 'Iloilo',  'capacity' => '30 buses', 'status' => 'Inactive'],
            ['name' => 'Manila Terminal',  'location' => 'Manila',  'capacity' => '80 buses', 'status' => 'Active'],
            ['name' => 'Dagupan Terminal', 'location' => 'Dagupan', 'capacity' => '35 buses', 'status' => 'Active'],
        ];

        return view('pages.routes.stops', ['terminals' => $terminals, 'locations' => collect($terminals)->pluck('location')]);
    }

    // Add Terminal form
    public function createStop()
    {
        return view('pages.routes.stop create', ['places' => $this->places]);
    }

    // Save Terminal
    public function storeStop(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status'   => ['required', 'in:Active,Inactive'],
            'address'  => ['nullable', 'string', 'max:255'],
            'contact'  => ['nullable', 'string', 'max:50'],
        ]);

        // TODO: Terminal::create($data);  // once you have the model and migration

        return redirect()->route('routes.stops')->with('success', "Terminal \"{$data['name']}\" saved.");
    }

    public function fares()
    {
        $fares = [
            ['route' => 'Manila - Baguio',   'type' => 'Bus',      'fare' => 450, 'status' => 'Active'],
            ['route' => 'Cebu - Davao',      'type' => 'Bus',      'fare' => 650, 'status' => 'Active'],
            ['route' => 'Iloilo - Bacolod',  'type' => 'Van',      'fare' => 350, 'status' => 'Active'],
            ['route' => 'Davao - Tagum',     'type' => 'Mini-bus', 'fare' => 150, 'status' => 'Active'],
            ['route' => 'Baguio - La Union', 'type' => 'Bus',      'fare' => 250, 'status' => 'Active'],
            ['route' => 'Manila - Dagupan',  'type' => 'Bus',      'fare' => 400, 'status' => 'Active'],
        ];

        return view('pages.routes.fares', [
            'fares'  => $fares,
            'routes' => collect($fares)->pluck('route')->unique(),
            'types'  => collect($fares)->pluck('type')->unique(),
        ]);
    }

        // Sample data (replace with your database queries later)
    private function editRouteOptions(): array
    {
        return [
            'locations' => ['Manila', 'Baguio', 'Cebu', 'Davao', 'Surigao', 'Butuan'],
            'statuses'  => ['Active', 'Inactive'],
        ];
    }

    private function editRouteFind($id): ?array
    {
        $routes = [
            1 => ['id' => 1, 'name' => 'Manila - Baguio', 'origin' => 'Manila',  'destination' => 'Baguio', 'distance' => 250, 'status' => 'Active', 'remarks' => 'Regular route for daily trips.'],
            2 => ['id' => 2, 'name' => 'Cebu - Davao',    'origin' => 'Cebu',    'destination' => 'Davao',  'distance' => 400, 'status' => 'Active', 'remarks' => ''],
            3 => ['id' => 3, 'name' => 'Surigao - Butuan','origin' => 'Surigao', 'destination' => 'Butuan', 'distance' => 120, 'status' => 'Inactive', 'remarks' => ''],
        ];

        return $routes[$id] ?? null;
    }

    // Display Edit Route page
    public function editRoute($id)
    {
        $route = $this->editRouteFind($id);
        abort_if(! $route, 404);

        return view('pages.routes.edit', ['routeData' => $route] + $this->editRouteOptions());
    }

    // Save the changes
    public function updateRoute(Request $request, $id)
    {
        abort_if(! $this->editRouteFind($id), 404);

        $o = $this->editRouteOptions();

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'origin'      => 'required|in:' . implode(',', $o['locations']),
            'destination' => 'required|different:origin|in:' . implode(',', $o['locations']),
            'distance'    => 'required|numeric|min:1',
            'status'      => 'required|in:' . implode(',', $o['statuses']),
            'remarks'     => 'nullable|string|max:500',
        ], [
            'destination.different' => 'Destination must be different from the origin.',
        ]);

        // TODO: save to your database, e.g. Route::findOrFail($id)->update($data);

        return redirect()->route('routes.index')->with('success', 'Route updated successfully.');
    }
        // Sample data (replace with your database queries later)
    private function editTerminalOptions(): array
    {
        return [
            'locations' => ['Manila', 'Baguio', 'Cebu', 'Davao', 'Surigao', 'Butuan'],
            'statuses'  => ['Active', 'Inactive'],
        ];
    }

    private function editTerminalFind($id): ?array
    {
        $terminals = [
            1 => ['id' => 1, 'name' => 'Baguio Terminal', 'location' => 'Baguio', 'capacity' => 50, 'status' => 'Active', 'address' => 'Gov. Pack Road, Baguio City', 'contact' => '(074) 442-0000', 'description' => 'Main bus terminal serving routes in Baguio City.'],
            2 => ['id' => 2, 'name' => 'Manila Terminal', 'location' => 'Manila', 'capacity' => 80, 'status' => 'Active', 'address' => 'Cubao, Quezon City', 'contact' => '(02) 8123-4567', 'description' => ''],
            3 => ['id' => 3, 'name' => 'Davao Terminal',  'location' => 'Davao',  'capacity' => 60, 'status' => 'Inactive', 'address' => 'Ecoland, Davao City', 'contact' => '(082) 123-4567', 'description' => ''],
        ];

        return $terminals[$id] ?? null;
    }

    // Display Edit Terminal page
    public function editTerminal($id)
    {
        $terminal = $this->editTerminalFind($id);
        abort_if(! $terminal, 404);

        return view('pages.routes.stops-edit', ['terminal' => $terminal] + $this->editTerminalOptions());
    }

    // Save the changes
    public function updateTerminal(Request $request, $id)
    {
        abort_if(! $this->editTerminalFind($id), 404);

        $o = $this->editTerminalOptions();

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'required|in:' . implode(',', $o['locations']),
            'capacity'    => 'required|integer|min:1',
            'status'      => 'required|in:' . implode(',', $o['statuses']),
            'address'     => 'required|string|max:255',
            'contact'     => 'required|string|max:30',
            'description' => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. Terminal::findOrFail($id)->update($data);

        return redirect()->route('routes.stops')->with('success', 'Terminal updated successfully.');
    }
        // Sample data (replace with your database queries later)
    private function editFareOptions(): array
    {
        return [
            'routes'       => ['Manila - Baguio', 'Cebu - Davao', 'Iloilo - Bacolod', 'Davao - Tagum', 'Baguio - La Union', 'Manila - Dagupan'],
            'vehicleTypes' => ['Bus', 'Van', 'Mini-bus', 'Multicab'],
            'statuses'     => ['Active', 'Inactive'],
        ];
    }

    private function editFareFind($id): ?array
    {
        $fares = [
            1 => ['id' => 1, 'route' => 'Manila - Baguio',   'vehicle_type' => 'Bus', 'base_fare' => 450.00, 'additional_fare' => 0.00, 'status' => 'Active', 'notes' => 'Standard fare for Manila to Baguio route.'],
            2 => ['id' => 2, 'route' => 'Cebu - Davao',      'vehicle_type' => 'Bus', 'base_fare' => 600.00, 'additional_fare' => 0.00, 'status' => 'Active', 'notes' => ''],
            3 => ['id' => 3, 'route' => 'Iloilo - Bacolod',  'vehicle_type' => 'Van', 'base_fare' => 250.00, 'additional_fare' => 0.00, 'status' => 'Inactive', 'notes' => ''],
        ];

        return $fares[$id] ?? null;
    }

    // Display Edit Fare page
    public function editFare($id)
    {
        $fare = $this->editFareFind($id);
        abort_if(! $fare, 404);

        return view('pages.routes.fares-edit', ['fare' => $fare] + $this->editFareOptions());
    }

    // Save the changes
    public function updateFare(Request $request, $id)
    {
        abort_if(! $this->editFareFind($id), 404);

        $o = $this->editFareOptions();

        $data = $request->validate([
            'route'           => 'required|in:' . implode(',', $o['routes']),
            'vehicle_type'    => 'required|in:' . implode(',', $o['vehicleTypes']),
            'base_fare'       => 'required|numeric|min:0',
            'status'          => 'required|in:' . implode(',', $o['statuses']),
            'additional_fare' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. Fare::findOrFail($id)->update($data);

        return redirect()->route('routes.fares')->with('success', 'Fare updated successfully.');
    }
}