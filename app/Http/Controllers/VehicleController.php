<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Support\Fmt;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private array $types = ['Bus', 'Van', 'Mini-bus', 'Multicab'];

    private function vehicleRow(Vehicle $v): array
    {
        return [
            'id'       => $v->id,
            'plate'    => $v->plate_no ?: '—',
            'type'     => $v->type ?: '—',
            'model'    => $v->make_model ?: ($v->model ?: ($v->name ?: '—')),
            'capacity' => $v->seats ?: ($v->capacity ?: 0),
            'status'   => Fmt::label($v->status ?: 'active'),
        ];
    }

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $type   = trim((string) $request->query('type', ''));
        $status = Fmt::key($request->query('status', ''));

        $vehicles = Vehicle::query()
            ->when($q !== '',      fn ($x) => $x->where('plate_no', 'like', "%{$q}%"))
            ->when($type !== '',   fn ($x) => $x->where('type', $type))
            ->when($status !== '', fn ($x) => $x->where('status', $status))
            ->orderBy('plate_no')
            ->get()
            ->map(fn ($v) => $this->vehicleRow($v))
            ->all();

        return view('pages.vehicles.index', [
            'vehicles' => $vehicles,
            'types'    => $this->types,
            'statuses' => ['Active', 'On Trip', 'Loading', 'On Queue', 'Inactive', 'Maintenance'],
        ]);
    }

    public function showVehicle($id)
    {
        return view('pages.vehicles.show', [
            'vehicle' => $this->vehicleRow(Vehicle::findOrFail($id)),
        ]);
    }
    private function editVehicleOptions(): array
    {
        return [
            'types'    => ['Bus', 'Van', 'Mini-bus', 'Multicab'],
            'statuses' => ['Active', 'Inactive', 'Maintenance'],
        ];
    }

    private function editVehicleFind($id): ?array
    {
        $v = Vehicle::find($id);
        return $v ? $this->vehicleRow($v) + ['notes' => (string) $v->description] : null;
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

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }
}