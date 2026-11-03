<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private array $types = ['Bus', 'Van', 'Mini-bus', 'Multicab'];

    private array $fuelTypes = ['Diesel', 'Gasoline', 'Electric', 'Hybrid'];

    private array $routeNames = [
        'Manila - Baguio',
        'Cebu - Davao',
        'Iloilo - Bacolod',
        'Davao - Tagum',
        'Baguio - La Union',
        'Manila - Dagupan',
    ];

    public function index()
    {
        $vehicles = [
            ['plate' => 'BUS-204', 'type' => 'Bus',      'model' => 'Hino',   'capacity' => 50, 'status' => 'Active'],
            ['plate' => 'VAN-017', 'type' => 'Van',      'model' => 'Toyota', 'capacity' => 15, 'status' => 'On Trip'],
            ['plate' => 'MB-006',  'type' => 'Mini-bus', 'model' => 'Isuzu',  'capacity' => 30, 'status' => 'Loading'],
            ['plate' => 'MC-031',  'type' => 'Multicab', 'model' => 'Suzuki', 'capacity' => 12, 'status' => 'On Queue'],
            ['plate' => 'BUS-205', 'type' => 'Bus',      'model' => 'Yutong', 'capacity' => 50, 'status' => 'Active'],
            ['plate' => 'VAN-018', 'type' => 'Van',      'model' => 'Toyota', 'capacity' => 15, 'status' => 'Inactive'],
        ];

        return view('pages.vehicles.index', [
            'vehicles' => $vehicles,
            'types'    => $this->types,
            'statuses' => ['Active', 'On Trip', 'Loading', 'On Queue', 'Inactive'],
        ]);
    }

    // Add Vehicle form
    public function create()
    {
        return view('pages.vehicles.vehicle create', [
            'types'     => $this->types,
            'fuelTypes' => $this->fuelTypes,
            'routes'    => $this->routeNames,
            'years'     => range((int) date('Y'), 1990),
        ]);
    }

    // Save Vehicle
    public function store(Request $request)
    {
        $data = $request->validate([
            'plate_no'       => ['required', 'string', 'max:20'],
            'type'           => ['required', 'in:' . implode(',', $this->types)],
            'make_model'     => ['required', 'string', 'max:120'],
            'capacity'       => ['required', 'integer', 'min:1', 'max:100'],
            'year'           => ['required', 'integer', 'between:1990,' . date('Y')],
            'fuel_type'      => ['required', 'in:' . implode(',', $this->fuelTypes)],
            'status'         => ['required', 'in:Active,Inactive,Maintenance'],
            'route_assigned' => ['nullable', 'string', 'max:120'],
            'description'    => ['nullable', 'string', 'max:1000'],
        ]);

        // TODO: Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', "Vehicle {$data['plate_no']} registered.");
    }

        // Sample data (replace with your database queries later)
    private function editVehicleOptions(): array
    {
        return [
            'types'    => ['Bus', 'Van', 'Mini-bus', 'Multicab'],
            'statuses' => ['Active', 'Inactive', 'Maintenance'],
        ];
    }

    private function editVehicleFind($id): ?array
    {
        $vehicles = [
            1 => ['id' => 1, 'plate' => 'BUS-204', 'type' => 'Bus',      'model' => 'Hino',   'capacity' => 50, 'status' => 'Active',      'notes' => 'Standard bus for regular routes.'],
            2 => ['id' => 2, 'plate' => 'VAN-017', 'type' => 'Van',      'model' => 'Toyota', 'capacity' => 15, 'status' => 'Active',      'notes' => ''],
            3 => ['id' => 3, 'plate' => 'MB-006',  'type' => 'Mini-bus', 'model' => 'Isuzu',  'capacity' => 30, 'status' => 'Active',      'notes' => ''],
            4 => ['id' => 4, 'plate' => 'MC-031',  'type' => 'Multicab', 'model' => 'Suzuki', 'capacity' => 12, 'status' => 'Inactive',    'notes' => ''],
            5 => ['id' => 5, 'plate' => 'BUS-205', 'type' => 'Bus',      'model' => 'Hino',   'capacity' => 50, 'status' => 'Active',      'notes' => ''],
            6 => ['id' => 6, 'plate' => 'BUS-206', 'type' => 'Bus',      'model' => 'Isuzu',  'capacity' => 50, 'status' => 'Maintenance', 'notes' => ''],
        ];

        return $vehicles[$id] ?? null;
    }

    // Display Edit Vehicle page
    public function editVehicle($id)
    {
        $vehicle = $this->editVehicleFind($id);
        abort_if(! $vehicle, 404);

        return view('pages.vehicles.edit', ['vehicle' => $vehicle] + $this->editVehicleOptions());
    }

    // Save the changes
    public function updateVehicle(Request $request, $id)
    {
        abort_if(! $this->editVehicleFind($id), 404);

        $o = $this->editVehicleOptions();

        $data = $request->validate([
            'plate'    => 'required|string|max:20',
            'type'     => 'required|in:' . implode(',', $o['types']),
            'model'    => 'required|string|max:100',
            'capacity' => 'required|integer|min:1|max:200',
            'status'   => 'required|in:' . implode(',', $o['statuses']),
            'notes'    => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. Vehicle::findOrFail($id)->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }
}