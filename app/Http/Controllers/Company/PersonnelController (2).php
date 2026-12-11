<?php

namespace App\Http\Controllers\Company;

use App\Models\{Assignment, Personnel};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonnelController extends BaseController
{
    public function index(Request $request)
    {
        $c = $this->company();
        $q = trim((string) $request->query('q'));

        $people = $c->personnel()->with('route', 'assignments.vehicle')
            ->when($q, fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('role', 'like', "%$q%")->orWhere('license_no', 'like', "%$q%")))
            ->orderBy('id')->paginate(5)->withQueryString();

        $all = $request->boolean('all');
        $assignments = $c->assignments()->with('personnel', 'vehicle', 'route')->latest('id')->when(! $all, fn ($x) => $x->limit(4))->get();

        return view('company.personnel', [
            'people' => $people, 'q' => $q, 'assignments' => $assignments, 'all' => $all,
            'routes' => \App\Models\BusRoute::where('status', 'Active')->orderBy('name')->get(),
            'staff' => $c->personnel()->where('status', 'Active')->orderBy('name')->get(),
            'vehicles' => $c->vehicles()->where('status', 'Active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $p = $this->company()->personnel()->create($this->validated($request) + ['status' => 'Active']);

        return back()->with('ok', "{$p->name} added.");
    }

    public function update(Request $request, Personnel $personnel)
    {
        $this->own($personnel);
        $personnel->update($this->validated($request) + $request->validate(['status' => 'required|in:Active,Inactive']));

        return back()->with('ok', "{$personnel->name} updated.");
    }

    public function destroy(Personnel $personnel)
    {
        $this->own($personnel)->delete();     // assignments go with it (cascade)

        return back()->with('ok', 'Removed.');
    }

    /* ---- vehicle assignments ---- */

    public function storeAssignment(Request $request)
    {
        $c = $this->company();
        $data = $request->validate([
            'personnel_id' => ['required', Rule::exists('personnel', 'id')->where('company_id', $c->id)],
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where('company_id', $c->id)],
            'bus_route_id' => 'required|exists:bus_routes,id',
        ]);

        // a person drives/conducts one unit at a time: retire their previous assignment
        $c->assignments()->where('personnel_id', $data['personnel_id'])->where('status', 'Active')->update(['status' => 'Inactive']);
        $c->assignments()->create($data + ['status' => 'Active']);

        return back()->with('ok', 'Assignment saved.');
    }

    public function updateAssignment(Request $request, Assignment $assignment)
    {
        $this->own($assignment);
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where('company_id', $this->company()->id)],
            'bus_route_id' => 'required|exists:bus_routes,id',
            'status' => 'required|in:Active,Inactive',
        ]);
        $assignment->update($data);

        return back()->with('ok', 'Assignment updated.');
    }

    public function destroyAssignment(Assignment $assignment)
    {
        $this->own($assignment)->delete();

        return back()->with('ok', 'Assignment removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'role' => 'required|in:Driver,Conductor',
            'contact' => 'required|string|max:30',
            'license_no' => 'nullable|string|max:30',
            'bus_route_id' => 'nullable|exists:bus_routes,id',
        ]);
    }
}
