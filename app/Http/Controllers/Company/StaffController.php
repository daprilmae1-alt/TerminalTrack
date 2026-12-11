<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Staff;
use App\Models\TerminalRoute;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    private function staffRules(): array
    {
        return [
            'name'       => 'required|string|max:80',
            'role'       => 'required|in:Driver,Conductor',
            'contact'    => 'required|string|max:30',
            'license_no' => 'nullable|string|max:40',
            'status'     => 'required|in:active,inactive',
        ];
    }

    /* ---------- Drivers & Conductors ---------- */

    public function index()
    {
        $staff = Staff::owned()->orderBy('name')->paginate(5);

        return view('company.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('company.staff.form', ['person' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->staffRules());
        $data['user_id'] = $request->user()->id;

        Staff::create($data);

        return redirect()->route('company.staff.index')->with('success', 'Saved.');
    }

    public function edit(int $id)
    {
        $person = Staff::owned()->findOrFail($id);

        return view('company.staff.form', compact('person'));
    }

    public function update(Request $request, int $id)
    {
        $person = Staff::owned()->findOrFail($id);
        $person->update($request->validate($this->staffRules()));

        return redirect()->route('company.staff.index')->with('success', 'Updated.');
    }

    public function destroy(int $id)
    {
        Staff::owned()->findOrFail($id)->delete();

        return redirect()->route('company.staff.index')->with('success', 'Removed.');
    }

    /* ---------- Assignments ---------- */

    public function assignments()
    {
        $assignments = Assignment::owned()
            ->with(['staff', 'vehicle', 'route'])
            ->latest()
            ->paginate(5);

        return view('company.staff.assignments', compact('assignments'));
    }

    public function createAssignment()
    {
        // Every active driver AND conductor of this company
        $allStaff = Staff::owned()
            ->where('status', 'active')
            ->whereIn('role', ['Driver', 'Conductor'])
            ->orderBy('name')
            ->get();

        return view('company.staff.assign', [
            'allStaff'   => $allStaff,
            'drivers'    => $allStaff->where('role', 'Driver')->values(),
            'conductors' => $allStaff->where('role', 'Conductor')->values(),
            'vehicles'   => Vehicle::owned()
                ->whereIn('status', ['active', 'available'])
                ->orderBy('plate_no')
                ->get(),
            'routes'     => TerminalRoute::owned()->orderBy('origin')->get(),
        ]);
    }

    public function assign(Request $request)
    {
        $uid = $request->user()->id;

        $data = $request->validate([
            // Driver/Conductor: any staff of this company
            'staff_id'          => ['required', Rule::exists('staff', 'id')->where('user_id', $uid)],
            // Second person (Conductor) is optional
            'conductor_id'      => ['nullable', Rule::exists('staff', 'id')->where('user_id', $uid)->where('role', 'Conductor')],
            'vehicle_id'        => ['required', Rule::exists('vehicles', 'id')->where('user_id', $uid)],
            'terminal_route_id' => ['required', Rule::exists('terminal_routes', 'id')->where('user_id', $uid)],
            'shift'             => ['nullable', 'in:AM,PM'],
            'assigned_date'     => ['nullable', 'date'],
        ]);

        $values = [
            'terminal_route_id' => $data['terminal_route_id'],
            'shift'             => $data['shift'] ?? 'AM',
            'assigned_date'     => $data['assigned_date'] ?? now()->toDateString(),
            'status'            => 'active',
        ];

        // Only saved if your assignments table has a conductor_id column
        if (Schema::hasColumn('assignments', 'conductor_id')) {
            $values['conductor_id'] = $data['conductor_id'] ?? null;
        }

        Assignment::updateOrCreate(
            ['user_id' => $uid, 'staff_id' => $data['staff_id'], 'vehicle_id' => $data['vehicle_id']],
            $values
        );

        return redirect()->route('company.staff.assignments')->with('success', 'Assignment saved.');
    }

    public function showAssignment(int $id)
    {
        $assignment = Assignment::owned()->with(['staff', 'vehicle', 'route'])->findOrFail($id);

        return view('company.staff.assignment-show', compact('assignment'));
    }

    public function toggleAssignment(int $id)
    {
        $a = Assignment::owned()->findOrFail($id);
        $a->update(['status' => $a->status === 'active' ? 'inactive' : 'active']);

        return back();
    }

    public function destroyAssignment(int $id)
    {
        Assignment::owned()->findOrFail($id)->delete();

        return redirect()->route('company.staff.assignments')->with('success', 'Assignment removed.');
    }
}