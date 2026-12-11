<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\RouteStop;
use App\Models\TerminalRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteManagementController extends Controller
{
    private const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    public function index(Request $request)
    {
        $name   = trim((string) $request->query('name', ''));
        $status = (string) $request->query('status', '');

        $routes = TerminalRoute::owned()
            ->when($name !== '', fn ($q) => $q->where(function ($w) use ($name) {
                $w->where('origin', 'like', "%{$name}%")
                  ->orWhere('destination', 'like', "%{$name}%");
            }))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('id')
            ->get();

        $statuses = self::STATUSES;

        return view('company.routes.manage', compact('routes', 'name', 'status', 'statuses'));
    }

    public function create()
    {
        return view('company.routes.form', ['route' => null, 'statuses' => self::STATUSES]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();

        $route = TerminalRoute::create($data);

        RouteStop::create(['terminal_route_id' => $route->id, 'name' => $data['origin'],      'position' => 0]);
        RouteStop::create(['terminal_route_id' => $route->id, 'name' => $data['destination'], 'position' => 1]);

        return redirect()->route('company.routes.manage')->with('success', 'Route added successfully.');
    }

    public function edit($id)
    {
        $route = TerminalRoute::owned()->findOrFail($id);

        return view('company.routes.form', ['route' => $route, 'statuses' => self::STATUSES]);
    }

    public function update(Request $request, $id)
    {
        $route = TerminalRoute::owned()->findOrFail($id);
        $data  = $this->validated($request);

        $route->update($data);

        $stops = $route->stops()->get();
        if ($stops->count() >= 2) {
            $stops->first()->update(['name' => $data['origin']]);
            $stops->last()->update(['name' => $data['destination']]);
        }

        return redirect()->route('company.routes.manage')->with('success', 'Route updated successfully.');
    }

    public function destroy($id)
    {
        $route = TerminalRoute::owned()->findOrFail($id);

        $route->delete();

        return redirect()->route('company.routes.manage')->with('success', 'Route deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'origin'      => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'integer', 'min:1', 'max:5000'],
            'status'      => ['required', Rule::in(array_keys(self::STATUSES))],
        ], [], ['distance_km' => 'distance']);
    }
}