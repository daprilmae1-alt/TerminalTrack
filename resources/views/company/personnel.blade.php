@extends('layouts.portal')
@section('title', 'Drivers & Conductors')
@section('content')
<x-tt.hero title="Drivers & Conductors" text="Manage your drivers and conductors, assign them to routes and vehicles, and keep your operations running smoothly."/>
<div class="lay">
    <div>
        <div class="card" style="margin-bottom:12px"><h3>➕ Add driver or conductor</h3>
            <form method="POST" action="{{ route('company.personnel.store') }}">@csrf
                <div class="two">
                    <label class="full">Full name *<input name="name" value="{{ old('name') }}" placeholder="Enter full name" required></label>
                    <label>Role *<select name="role" required><option value="">Select role</option><option>Driver</option><option>Conductor</option></select></label>
                    <label>Contact number *<input name="contact" value="{{ old('contact') }}" placeholder="Enter contact number" required></label>
                    <label>License no.<input name="license_no" value="{{ old('license_no') }}" placeholder="Enter license number"></label>
                    <label class="full">Assigned route<select name="bus_route_id"><option value="">Select route</option>@foreach ($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></label>
                </div>
                <div class="acts" style="justify-content:flex-start"><button class="btn">💾 Save</button></div>
            </form></div>
        <div class="card"><h3>🔗 Add vehicle assignment</h3>
            <form method="POST" action="{{ route('company.assignments.store') }}">@csrf
                <div class="two">
                    <label>Driver/Conductor *<select name="personnel_id" required><option value="">Select personnel</option>@foreach ($staff as $s)<option value="{{ $s->id }}">{{ $s->name }} ({{ $s->role }})</option>@endforeach</select></label>
                    <label>Vehicle *<select name="vehicle_id" required><option value="">Select vehicle</option>@foreach ($vehicles as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach</select></label>
                    <label class="full">Route *<select name="bus_route_id" required><option value="">Select route</option>@foreach ($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></label>
                </div>
                <div class="acts" style="justify-content:flex-start"><button class="btn">Assign</button></div>
            </form></div>
    </div>
    <div>
        <div class="card" style="margin-bottom:12px"><h3>👥 My drivers & conductors
            <form method="GET" action="{{ route('company.personnel.index') }}" class="searchbar"><input name="q" value="{{ $q }}" placeholder="🔍 Search by name, role or license no."></form></h3>
            <div class="wrap"><table><tr><th>Name</th><th>Role</th><th>Contact</th><th>License no.</th><th>Assigned unit</th><th>Status</th><th>Actions</th></tr>
            @forelse ($people as $p)
                <tr><td>{{ $p->name }}</td><td><x-tt.pill :s="$p->role"/></td><td>{{ $p->contact }}</td><td>{{ $p->license_no ?: '—' }}</td>
                <td>{{ $p->assignments->where('status', 'Active')->map(fn ($a) => $a->vehicle?->name)->filter()->implode(', ') ?: '—' }}</td>
                <td><x-tt.pill :s="$p->status"/></td>
                <td style="white-space:nowrap">
                    <button type="button" class="ib" title="Edit" onclick="editRow(this)" data-dialog="editPerson" data-action="{{ route('company.personnel.update', $p) }}"
                        data-name="{{ $p->name }}" data-role="{{ $p->role }}" data-contact="{{ $p->contact }}" data-license_no="{{ $p->license_no }}"
                        data-bus_route_id="{{ $p->bus_route_id }}" data-status="{{ $p->status }}">✏️</button>
                    <form method="POST" action="{{ route('company.personnel.destroy', $p) }}" class="inl" onsubmit="return confirm('Remove this person and their assignments?')">@csrf @method('DELETE')<button class="ib" title="Delete">🗑️</button></form>
                </td></tr>
            @empty <tr><td colspan="7" class="muted">Nobody found.</td></tr> @endforelse
            </table></div>
            <x-tt.pager :p="$people"/></div>
        <div class="card"><h3>🪪 My assignments</h3>
            <div class="wrap"><table><tr><th>Name</th><th>Role</th><th>Vehicle</th><th>Route</th><th>Status</th><th>Actions</th></tr>
            @forelse ($assignments as $a)
                <tr><td>{{ $a->personnel->name }}</td><td><x-tt.pill :s="$a->personnel->role"/></td><td>{{ $a->vehicle->name }}</td><td>{{ $a->route->name }}</td><td><x-tt.pill :s="$a->status"/></td>
                <td style="white-space:nowrap">
                    <button type="button" class="ib" title="Edit" onclick="editRow(this)" data-dialog="editAssign" data-action="{{ route('company.assignments.update', $a) }}"
                        data-vehicle_id="{{ $a->vehicle_id }}" data-bus_route_id="{{ $a->bus_route_id }}" data-status="{{ $a->status }}">✏️</button>
                    <form method="POST" action="{{ route('company.assignments.destroy', $a) }}" class="inl" onsubmit="return confirm('Remove this assignment?')">@csrf @method('DELETE')<button class="ib" title="Delete">🗑️</button></form>
                </td></tr>
            @empty <tr><td colspan="6" class="muted">No assignments yet.</td></tr> @endforelse
            </table></div>
            <p style="text-align:right;margin:8px 0 0;font-size:12px">
                @if ($all)<a href="{{ route('company.personnel.index') }}" style="color:var(--pri)">Show fewer ←</a>
                @else<a href="{{ route('company.personnel.index', ['all' => 1]) }}" style="color:var(--pri)">View all assignments →</a>@endif</p></div>
    </div>
</div>

<dialog id="editPerson"><h3>✏️ Edit driver / conductor</h3>
    <form method="POST">@csrf @method('PUT')
        <label>Full name<input name="name" required></label>
        <label>Role<select name="role"><option>Driver</option><option>Conductor</option></select></label>
        <label>Contact number<input name="contact" required></label>
        <label>License no.<input name="license_no"></label>
        <label>Assigned route<select name="bus_route_id"><option value="">—</option>@foreach ($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></label>
        <label>Status<select name="status"><option>Active</option><option>Inactive</option></select></label>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Save</button></div>
    </form></dialog>
<dialog id="editAssign"><h3>✏️ Edit assignment</h3>
    <form method="POST">@csrf @method('PUT')
        <label>Vehicle<select name="vehicle_id">@foreach ($vehicles as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach</select></label>
        <label>Route<select name="bus_route_id">@foreach ($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select></label>
        <label>Status<select name="status"><option>Active</option><option>Inactive</option></select></label>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Save</button></div>
    </form></dialog>
@endsection
