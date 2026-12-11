<?php

namespace App\Http\Controllers;

use App\Models\TerminalRoute;
use App\Support\Fmt;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    private array $places = ['Manila', 'Baguio', 'Cebu', 'Davao', 'Iloilo', 'Bacolod', 'Tagum', 'La Union', 'Dagupan', 'Surigao', 'Butuan'];

    private function routeRow(TerminalRoute $r): array
    {
        $company = optional(optional($r->user)->company)->name;

        return [
            'id'          => $r->id,
            'name'        => $r->name,
            'origin'      => $r->origin,
            'destination' => $r->destination,
            'distance'    => $r->distance_km,
            'status'      => Fmt::label($r->status ?: 'active'),
            'remarks'     => $company ? 'Operated by ' . $company . '.' : '',
        ];
    }

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = strtolower(trim((string) $request->query('status', '')));

        $routes = TerminalRoute::with('user.company')
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('origin', 'like', "%{$q}%")
                ->orWhere('destination', 'like', "%{$q}%")))
            ->when($status !== '', fn ($x) => $x->where('status', $status))
            ->orderBy('origin')->orderBy('destination')
            ->get()
            ->map(function ($r) {
                $row = $this->routeRow($r);
                $row['distance'] = $row['distance'] ? $row['distance'] . ' km' : '—';
                return $row;
            })->all();

        return view('pages.routes.index', compact('routes'));
    }

    public function showRoute($id)
    {
        $route = TerminalRoute::with('user.company')->findOrFail($id);
        return view('pages.routes.show', ['routeData' => $this->routeRow($route)]);
    }

    private function terminalsData(): array
    {
        $found  = [];
        $routes = TerminalRoute::with(['stops', 'user.company'])->get();

        $allowed = $routes
            ->flatMap(fn ($r) => [mb_strtolower(trim($r->origin)), mb_strtolower(trim($r->destination))])
            ->unique()->all();

        foreach ($routes as $route) {
            foreach ($route->stops as $s) {
                $key = mb_strtolower(trim($s->name));
                if (! in_array($key, $allowed, true)) continue;

                $found[$key] ??= ['id' => $s->id, 'name' => ucfirst(trim($s->name)), 'routes' => [], 'companies' => [], 'active' => false];
                $found[$key]['routes'][]    = $route->name;
                $found[$key]['companies'][] = optional(optional($route->user)->company)->name;
                if (strtolower($route->status ?: 'active') === 'active') $found[$key]['active'] = true;
            }
        }

        $rows = [];
        foreach ($found as $t) {
            $routes    = array_values(array_unique($t['routes']));
            $companies = implode(', ', array_unique(array_filter($t['companies'])));

            $rows[$t['id']] = [
                'id'          => $t['id'],
                'name'        => $t['name'],
                // every route that passes through this stop (no more "+3 more")
                'location'    => implode(', ', $routes),
                'routes'      => $routes,
                'capacity'    => '—',
                'status'      => $t['active'] ? 'Active' : 'Inactive',
                'address'     => '',
                'contact'     => '',
                'description' => 'Routes: ' . implode(', ', $routes) . ($companies ? '. Added by ' . $companies . '.' : ''),
            ];
        }

        return $rows;
    }

    public function stops(Request $request)
    {
        $all = collect($this->terminalsData())->values();

        $terminals = $all
            ->filter(fn ($t) => (! $request->filled('q') || stripos($t['name'], $request->input('q')) !== false)
                && (! $request->filled('location') || in_array($request->input('location'), $t['routes'], true))
                && (! $request->filled('status') || $t['status'] === $request->input('status')))
            ->map(function ($t) {
                if (is_numeric($t['capacity'])) $t['capacity'] .= ' buses';
                return $t;
            })->values()->all();

        return view('pages.routes.stops', [
            'terminals' => $terminals,
            'locations' => $all->pluck('routes')->flatten()->unique()->sort()->values(),
        ]);
    }

    public function createStop()
    {
        return view('pages.routes.stop create', ['places' => $this->places]);
    }

    public function storeStop(Request $request)
    {
        return redirect()->route('routes.stops')->with('error', 'Stops are added from the company account.');
    }

    private function fareRows(): array
    {
        $rows = [];

        TerminalRoute::with('stops.fares')->orderBy('origin')->orderBy('destination')->get()
            ->each(function ($route) use (&$rows) {
                $last = $route->stops->last();
                if (! $last) return;

                foreach ($last->fares as $fare) {
                    if ($fare->amount === null) continue;

                    $rows[] = [
                        'id'              => $fare->id,
                        'route'           => $route->name,
                        'vehicle_type'    => $fare->vehicle_type,
                        'base_fare'       => (float) $fare->amount,
                        'additional_fare' => 0.00,
                        'status'          => Fmt::label($route->status ?: 'active'),
                        'notes'           => '',
                    ];
                }
            });

        return $rows;
    }

    public function fares(Request $request)
    {
        $all   = $this->fareRows();
        $route = (string) $request->query('route', '');
        $type  = (string) $request->query('type', '');

        $fares = array_values(array_filter($all, fn ($f) =>
            ($route === '' || $f['route'] === $route) &&
            ($type === '' || $f['vehicle_type'] === $type)));

        return view('pages.routes.fares', [
            'fares'  => $fares,
            'routes' => collect($all)->pluck('route')->unique()->values(),
            'types'  => collect($all)->pluck('vehicle_type')->unique()->values(),
        ]);
    }

    public function showTerminal($id)
    {
        $terminal = $this->terminalsData()[(int) $id] ?? null;
        abort_if(! $terminal, 404);

        return view('pages.routes.stops-show', ['terminal' => $terminal]);
    }

    public function editTerminal($id)
    {
        $terminal = $this->terminalsData()[(int) $id] ?? null;
        abort_if(! $terminal, 404);

        return view('pages.routes.stops-edit', [
            'terminal'  => $terminal,
            'locations' => [$terminal['location']],
            'statuses'  => ['Active', 'Inactive'],
        ]);
    }

    public function updateTerminal(Request $request, $id)
    {
        return redirect()->route('routes.stops')->with('error', 'Stops are edited from the company account.');
    }

    private function editFareOptions(): array
    {
        return [
            'routes'       => collect($this->fareRows())->pluck('route')->unique()->values()->all(),
            'vehicleTypes' => ['Bus', 'Van', 'Mini-bus', 'Multicab'],
            'statuses'     => ['Active', 'Inactive'],
        ];
    }

    private function editFareFind($id): ?array
    {
        return collect($this->fareRows())->firstWhere('id', (int) $id);
    }

    public function showFare($id)
    {
        $fare = $this->editFareFind($id);
        abort_if(! $fare, 404);

        return view('pages.routes.fares-show', ['fare' => $fare]);
    }

    public function editFare($id)
    {
        $fare = $this->editFareFind($id);
        abort_if(! $fare, 404);

        return view('pages.routes.fares-edit', ['fare' => $fare] + $this->editFareOptions());
    }

    public function updateFare(Request $request, $id)
    {
        abort_if(! $this->editFareFind($id), 404);
        $o = $this->editFareOptions();

        $request->validate([
            'route'           => 'required|in:' . implode(',', $o['routes']),
            'vehicle_type'    => 'required|in:' . implode(',', $o['vehicleTypes']),
            'base_fare'       => 'required|numeric|min:0',
            'status'          => 'required|in:' . implode(',', $o['statuses']),
            'additional_fare' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
        ]);

        return redirect()->route('routes.fares')->with('success', 'Fare updated successfully.');
    }
}