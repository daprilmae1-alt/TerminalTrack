@extends('layouts.portal')
@section('title', 'My Vehicles')
@section('content')
<x-tt.hero title="My Vehicles" text="Manage your vehicles, add new ones, and keep track of their details and status."/>
<div class="lay">
    <div class="card"><h3>🚌 Add vehicle</h3>
        <form method="POST" action="{{ route('company.vehicles.store') }}">@csrf
            <label>Unit name</label><input name="name" value="{{ old('name') }}" placeholder="Bus 103" required>
            <label>Plate number</label><input name="plate_no" value="{{ old('plate_no') }}" placeholder="ABC 1234" required>
            <label>Vehicle type</label>
            <select name="type" id="vtype" onchange="document.getElementById('vseats').value = {Bus:45,Van:15}[this.value]">
                @foreach (array_keys(\App\Models\Vehicle::TYPES) as $t)<option @selected(old('type') === $t)>{{ $t }}</option>@endforeach
            </select>
            <label>Seat capacity</label><input type="number" name="seats" id="vseats" min="1" max="99" value="{{ old('seats', 45) }}" required>
            <div class="acts" style="justify-content:flex-start"><button class="btn">💾 Save vehicle</button></div>
        </form></div>
    <div class="card"><h3>🚌 My vehicles</h3>
        <div class="wrap"><table><tr><th>Name</th><th>Plate</th><th>Type</th><th>Seats</th><th>Status</th><th></th></tr>
        @forelse ($vehicles as $v)
            <tr><td>{{ $v->name }}</td><td>{{ $v->plate_no }}</td><td>{{ $v->type }}</td><td>{{ $v->seats }}</td><td><x-tt.pill :s="$v->status"/></td>
            <td><button type="button" class="btn o s" onclick="editRow(this)" data-dialog="editVehicle" data-action="{{ route('company.vehicles.update', $v) }}"
                data-name="{{ $v->name }}" data-plate_no="{{ $v->plate_no }}" data-type="{{ $v->type }}" data-seats="{{ $v->seats }}" data-status="{{ $v->status }}">Edit</button></td></tr>
        @empty <tr><td colspan="6" class="muted">No vehicles yet — add your first unit.</td></tr> @endforelse
        </table></div></div>
</div>
<dialog id="editVehicle"><h3>✏️ Edit vehicle</h3>
    <form method="POST">@csrf @method('PUT')
        <label>Unit name</label><input name="name" required>
        <label>Plate number</label><input name="plate_no" required>
        <label>Vehicle type</label><select name="type">@foreach (array_keys(\App\Models\Vehicle::TYPES) as $t)<option>{{ $t }}</option>@endforeach</select>
        <label>Seat capacity</label><input type="number" name="seats" min="1" max="99" required>
        <label>Status</label><select name="status"><option>Active</option><option>Inactive</option></select>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Save</button></div>
    </form></dialog>
@endsection
