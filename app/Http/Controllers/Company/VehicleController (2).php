<?php

namespace App\Http\Controllers\Company;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends BaseController
{
    public function index()
    {
        return view('company.vehicles', ['vehicles' => $this->company()->vehicles()->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $v = $this->company()->vehicles()->create($data + ['status' => 'Active']);

        return back()->with('ok', "{$v->name} added.");
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->own($vehicle);
        $vehicle->update($this->validated($request) + ['status' => $request->validate(['status' => 'required|in:Active,Inactive'])['status']]);

        return back()->with('ok', "{$vehicle->name} updated.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:60',
            'plate_no' => 'required|string|max:20',
            'type' => ['required', Rule::in(array_keys(Vehicle::TYPES))],
            'seats' => 'required|integer|min:1|max:99',
        ]);
    }
}
