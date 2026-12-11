<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\TerminalRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    private const TYPES = ['Bus', 'Van', 'Mini-bus', 'Multicab'];
    private const FUELS = ['Diesel', 'Gasoline', 'Electric', 'Hybrid', 'LPG'];

    private function statuses(): array
    {
        return [
            'active'      => 'Active',
            'inactive'    => 'Inactive',
            'maintenance' => 'Maintenance',
        ];
    }

    private function years(): array
    {
        return range((int) date('Y'), 1990);
    }

    private function routeOptions(?Vehicle $vehicle = null): array
    {
        $table   = (new TerminalRoute)->getTable();
        $columns = Schema::getColumnListing($table);

        $nameColumn = collect(['route_name', 'name', 'route', 'title', 'label'])
            ->first(fn ($c) => in_array($c, $columns, true));

        $routes = TerminalRoute::query()->get()
            ->map(function ($r) use ($nameColumn) {
                if ($nameColumn && ! empty($r->{$nameColumn})) {
                    return $r->{$nameColumn};
                }

                $origin      = $r->origin ?? $r->origin_name ?? $r->from ?? null;
                $destination = $r->destination ?? $r->destination_name ?? $r->to ?? null;

                return ($origin && $destination) ? "{$origin} – {$destination}" : null;
            })
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        if ($vehicle && $vehicle->route && ! in_array($vehicle->route, $routes, true)) {
            $routes[] = $vehicle->route;
        }

        return $routes;
    }

    private function formData(?Vehicle $vehicle = null): array
    {
        return [
            'vehicle'  => $vehicle,
            'types'    => self::TYPES,
            'fuels'    => self::FUELS,
            'years'    => $this->years(),
            'statuses' => $this->statuses(),
            'routes'   => $this->routeOptions($vehicle),
        ];
    }

    public function index(Request $request)
    {
        $plate  = trim((string) $request->query('plate', ''));
        $type   = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $vehicles = Vehicle::query()
            ->when($plate !== '',  fn ($q) => $q->where('plate_no', 'like', "%{$plate}%"))
            ->when($type !== '',   fn ($q) => $q->where('type', $type))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->get();

        return view('company.vehicles.index', [
            'vehicles' => $vehicles,
            'types'    => self::TYPES,
            'plate'    => $plate,
            'type'     => $type,
            'status'   => $status,
        ]);
    }

    public function create()
    {
        return view('company.vehicles.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['name']       = $data['make_model'];
        $data['user_id']    = auth()->id();
        $data['company_id'] = optional(auth()->user()->company)->id;

        Vehicle::create($data);

        return redirect()->route('company.vehicles.index')
            ->with('success', 'Vehicle registered successfully.');
    }

    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return view('company.vehicles.edit', $this->formData($vehicle));
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $data = $this->validated($request, $vehicle->id);
        $data['name'] = $data['make_model'];

        $vehicle->update($data);

        return redirect()->route('company.vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'plate_no'          => ['required', 'string', 'max:20',
                                    Rule::unique('vehicles', 'plate_no')->ignore($ignoreId)],
            'type'              => ['required', Rule::in(self::TYPES)],
            'make_model'        => ['required', 'string', 'max:100'],
            'seats'             => ['required', 'integer', 'min:1', 'max:100'],
            'year_manufactured' => ['required', Rule::in($this->years())],
            'fuel_type'         => ['required', Rule::in(self::FUELS)],
            'status'            => ['required', Rule::in(array_keys($this->statuses()))],
            'route'             => ['nullable', 'string', 'max:150'],
            'description'       => ['nullable', 'string', 'max:1000'],
        ]);
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::owned()->findOrFail($id);

        try {
            $vehicle->delete();
        } catch (\Throwable $e) {
            return back()->with('error', 'This vehicle is still used by trips or assignments, so it cannot be deleted.');
        }

        return redirect()->route('company.vehicles.index')->with('success', 'Vehicle deleted.');
    }
}