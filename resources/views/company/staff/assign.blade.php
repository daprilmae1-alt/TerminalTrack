@extends('layouts.company')
@section('title', 'Add Vehicle Assignments')

@section('content')
@include('company._banner', [
    'title' => 'Add Vehicle Assignments',
    'sub'   => 'Assign vehicles to drivers or conductors.',
])

<section class="tt-card co-card--spaced" style="max-width:780px">
  <div class="tt-card__head">
    <i class="bi bi-bus-front"></i>
    <h3>Add Vehicle Assignments</h3>
  </div>

  <form method="POST" action="{{ route('company.staff.assign') }}">
    @csrf

    <div class="co-set-row">
      <div class="tt-field">
        <label for="staff_id">Driver/Conductor *</label>
        <select id="staff_id" name="staff_id" class="tt-select @error('staff_id') is-invalid @enderror" required>
          <option value="">Select personnel</option>
          @foreach($allStaff as $s)
            <option value="{{ $s->id }}" @selected(old('staff_id') == $s->id)>{{ $s->name }} ({{ $s->role }})</option>
          @endforeach
        </select>
        @error('staff_id')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="terminal_route_id">Route *</label>
        <select id="terminal_route_id" name="terminal_route_id" class="tt-select @error('terminal_route_id') is-invalid @enderror" required>
          <option value="">Select route</option>
          @foreach($routes as $r)
            <option value="{{ $r->id }}" @selected(old('terminal_route_id') == $r->id)>
              {{ $r->origin }}@if($r->destination) – {{ $r->destination }}@endif
            </option>
          @endforeach
        </select>
        @error('terminal_route_id')<span class="tt-error">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="co-set-row" style="margin-top:14px">
      <div class="tt-field">
        <label for="vehicle_id">Vehicle *</label>
        <select id="vehicle_id" name="vehicle_id" class="tt-select @error('vehicle_id') is-invalid @enderror" required>
          <option value="">Select vehicle</option>
          @foreach($vehicles as $v)
            <option value="{{ $v->id }}" @selected(old('vehicle_id') == $v->id)>
              {{ $v->plate_no }}@if($v->name) – {{ $v->name }}@endif
            </option>
          @endforeach
        </select>
        @error('vehicle_id')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="shift">Shift</label>
        <select id="shift" name="shift" class="tt-select">
          <option value="AM" @selected(old('shift') === 'AM')>AM</option>
          <option value="PM" @selected(old('shift') === 'PM')>PM</option>
        </select>
      </div>
    </div>

    <div class="co-set-row" style="margin-top:14px">
      <div class="tt-field">
        <label for="conductor_id">Conductor</label>
        <select id="conductor_id" name="conductor_id" class="tt-select">
          <option value="">Select conductor</option>
          @foreach($conductors as $c)
            <option value="{{ $c->id }}" @selected(old('conductor_id') == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="tt-form-actions tt-form-actions--start">
      <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-save"></i> Assign Vehicle</button>
      <a href="{{ route('company.staff.assignments') }}" class="tt-btn tt-btn--soft">Cancel</a>
    </div>
  </form>
</section>
@endsection