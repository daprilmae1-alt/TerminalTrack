@extends('layouts.company')
@section('title', 'Schedule a Trip')

@section('content')
@include('company._banner', ['title' => 'Schedule a Trip', 'sub' => 'Add a trip for one of your vehicles and routes.'])

<div class="tt-card">
  <div class="tt-card__head"><i class="bi bi-calendar-plus"></i><h3>Schedule a trip</h3></div>
  <form method="POST" action="{{ route('company.standby.schedule') }}" class="co-inline-form">
    @csrf
    <div class="tt-field"><label>Vehicle</label>
      <select name="vehicle_id" class="tt-select">
        <option value="">Select vehicle</option>
        @foreach($vehicles as $v)<option value="{{ $v->id }}" @selected(old('vehicle_id') == $v->id)>{{ $v->name }}</option>@endforeach
      </select></div>
    <div class="tt-field"><label>Route</label>
      <select name="terminal_route_id" class="tt-select">
        <option value="">Select route</option>
        @foreach($routes as $r)<option value="{{ $r->id }}" @selected(old('terminal_route_id', optional($route)->id) == $r->id)>{{ $r->name }}</option>@endforeach
      </select></div>
    <div class="tt-field"><label>Date</label><input type="date" name="trip_date" class="tt-input" value="{{ old('trip_date', today()->toDateString()) }}"></div>
    <div class="tt-field"><label>Departure</label><input type="time" name="departure_time" class="tt-input" value="{{ old('departure_time') }}"></div>
    <button class="tt-btn tt-btn--primary">Schedule</button>
  </form>
</div>
@endsection