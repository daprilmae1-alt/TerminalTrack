@extends('layouts.company')
@section('title', 'Drivers & Conductors')

@section('content')
@include('company._banner', ['title' => 'Drivers & Conductors', 'sub' => 'Manage your drivers and conductors, assign them to routes and vehicles, and keep your operations running smoothly.'])

<div class="co-grid co-grid--side">

  {{-- Add / edit person --}}
  <div class="tt-card">
    <div class="tt-card__head"><i class="bi bi-person-plus"></i><h3>{{ $editing ? 'Edit person' : 'Add driver or conductor' }}</h3></div>
    <form method="POST" class="co-stack"
          action="{{ $editing ? route('company.staff.update', $editing->id) : route('company.staff.store') }}">
      @csrf
      @if($editing) @method('PUT') @endif

      <div class="co-two">
        <div class="tt-field"><label>Full name *</label>
          <input name="name" class="tt-input" value="{{ old('name', $editing->name ?? '') }}" placeholder="Enter full name"></div>
        <div class="tt-field"><label>Role *</label>
          <select name="role" class="tt-select">
            <option value="">Select role</option>
            @foreach(['Driver', 'Conductor'] as $r)<option @selected(old('role', $editing->role ?? '') === $r)>{{ $r }}</option>@endforeach
          </select></div>
      </div>
      <div class="co-two">
        <div class="tt-field"><label>Contact number *</label>
          <input name="contact" class="tt-input" value="{{ old('contact', $editing->contact ?? '') }}" placeholder="Enter contact number"></div>
        <div class="tt-field"><label>License no.</label>
          <input name="license_no" class="tt-input" value="{{ old('license_no', $editing->license_no ?? '') }}" placeholder="Enter license number"></div>
      </div>
      <div class="tt-field"><label>Assigned route</label>
        <select name="terminal_route_id" class="tt-select">
          <option value="">Select route</option>
          @foreach($routes as $r)<option value="{{ $r->id }}" @selected(old('terminal_route_id', $editing->terminal_route_id ?? '') == $r->id)>{{ $r->name }}</option>@endforeach
        </select></div>
      @if($editing)
        <div class="tt-field"><label>Status</label>
          <select name="status" class="tt-select">
            @foreach(['active', 'inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $editing->status) === $s)>{{ ucfirst($s) }}</option>@endforeach
          </select></div>
      @endif

      <div class="co-row">
        <button class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save</button>
        @if($editing)<a href="{{ route('company.staff.index') }}" class="co-link">Cancel</a>@endif
      </div>
    </form>
  </div>

  {{-- People list --}}
  <div class="tt-card">
    <div class="tt-card__head">
      <i class="bi bi-people"></i><h3>My drivers & conductors</h3>
      <form method="GET" action="{{ route('company.staff.index') }}" class="tt-card__tools">
        <div class="tt-input-icon">
          <i class="bi bi-search"></i>
          <input name="q" value="{{ request('q') }}" class="tt-input" placeholder="Search by name, role or license no.">
        </div>
      </form>
    </div>
    <div class="tt-table-wrap">
      <table class="tt-table">
        <thead><tr><th>Name</th><th>Role</th><th>Contact</th><th>License no.</th><th>Assigned unit</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          @forelse($staff as $p)
            <tr>
              <td>{{ $p->name }}</td>
              <td>@include('company._badge', ['s' => $p->role])</td>
              <td>{{ $p->contact }}</td>
              <td>{{ $p->license_no ?: '—' }}</td>
              <td>{{ optional(optional($p->assignment)->vehicle)->name ?? '—' }}</td>
              <td>@include('company._badge', ['s' => $p->status])</td>
              <td>
                <div class="tt-actions">
                  <a class="tt-icon-btn" href="{{ route('company.staff.index', ['edit' => $p->id]) }}"><i class="bi bi-pencil-square"></i> Edit</a>
                  <form method="POST" action="{{ route('company.staff.destroy', $p->id) }}" onsubmit="return confirm('Remove {{ addslashes($p->name) }}?')">
                    @csrf @method('DELETE')
                    <button class="tt-icon-btn tt-icon-btn--danger"><i class="bi bi-trash3"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="tt-empty">No drivers or conductors found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('company._pager', ['paginator' => $staff])
  </div>

  {{-- Add assignment --}}
  <div class="tt-card">
    <div class="tt-card__head"><i class="bi bi-clipboard-plus"></i><h3>Add vehicle assignment</h3></div>
    <form method="POST" action="{{ route('company.staff.assign') }}" class="co-stack">
      @csrf
      <div class="co-two">
        <div class="tt-field"><label>Driver/Conductor *</label>
          <select name="staff_id" class="tt-select">
            <option value="">Select personnel</option>
            @foreach($allStaff as $p)<option value="{{ $p->id }}">{{ $p->name }} ({{ $p->role }})</option>@endforeach
          </select></div>
        <div class="tt-field"><label>Vehicle *</label>
          <select name="vehicle_id" class="tt-select">
            <option value="">Select vehicle</option>
            @foreach($vehicles as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach
          </select></div>
      </div>
      <div class="tt-field"><label>Route *</label>
        <select name="terminal_route_id" class="tt-select">
          <option value="">Select route</option>
          @foreach($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
        </select></div>
      <div><button class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Assign</button></div>
    </form>
  </div>

  {{-- Assignments --}}
  <div class="tt-card">
    <div class="tt-card__head"><i class="bi bi-person-vcard"></i><h3>My assignments</h3></div>
    <div class="tt-table-wrap">
      <table class="tt-table">
        <thead><tr><th>Name</th><th>Role</th><th>Vehicle</th><th>Route</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          @forelse($assignments as $a)
            <tr>
              <td>{{ $a->staff->name ?? '—' }}</td>
              <td>@include('company._badge', ['s' => $a->staff->role ?? '—'])</td>
              <td>{{ $a->vehicle->name ?? '—' }}</td>
              <td>{{ $a->route->name ?? '—' }}</td>
              <td>@include('company._badge', ['s' => $a->status])</td>
              <td>
                <div class="tt-actions">
                  <form method="POST" action="{{ route('company.staff.assignment.toggle', $a->id) }}">
                    @csrf @method('PATCH')
                    <button class="tt-icon-btn" title="Toggle active / inactive"><i class="bi bi-arrow-repeat"></i> {{ $a->status === 'active' ? 'Deactivate' : 'Activate' }}</button>
                  </form>
                  <form method="POST" action="{{ route('company.staff.assignment.destroy', $a->id) }}" onsubmit="return confirm('Remove this assignment?')">
                    @csrf @method('DELETE')
                    <button class="tt-icon-btn tt-icon-btn--danger"><i class="bi bi-trash3"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="tt-empty">No assignments yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
