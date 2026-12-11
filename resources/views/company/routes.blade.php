@extends('layouts.company')
@section('title', 'Routes & Fares')

@section('content')
@include('company._banner', ['title' => 'Routes & Fares', 'sub' => 'Manage your routes, stops and fares with ease.'])

<div class="co-grid co-grid--side">

  <div class="tt-card">
    <div class="tt-card__head"><i class="bi bi-signpost-split"></i><h3>Route</h3></div>

    @if($routes->count())
      <form method="GET" action="{{ route('company.routes.index') }}" class="co-stack">
        <div class="tt-field"><label>Select route</label>
          <select name="route" class="tt-select" onchange="this.form.submit()">
            @foreach($routes as $r)
              <option value="{{ $r->id }}" @selected($route && $route->id === $r->id)>{{ $r->name }}</option>
            @endforeach
          </select></div>
        <div class="tt-field"><label>Vehicle type</label>
          <select name="type" class="tt-select" onchange="this.form.submit()">
            @foreach($types as $t)
              <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
            @endforeach
          </select></div>
      </form>
    @endif

    <div class="co-side-body">
      <details class="co-details" @if(! $routes->count() || $errors->has('origin') || $errors->has('destination')) open @endif>
        <summary class="tt-btn tt-btn--primary"><i class="bi bi-plus-circle"></i> Add new route</summary>
        <form method="POST" action="{{ route('company.routes.store') }}" class="co-stack" style="padding:0">
          @csrf
          <div class="tt-field"><label>Origin</label>
            <input name="origin" class="tt-input" value="{{ old('origin') }}" placeholder="Surigao City"></div>
          <div class="tt-field"><label>Stops in between <small>(one per line)</small></label>
            <textarea name="stops" class="tt-textarea" placeholder="Placer&#10;Cantilan">{{ old('stops') }}</textarea></div>
          <div class="tt-field"><label>Destination</label>
            <input name="destination" class="tt-input" value="{{ old('destination') }}" placeholder="Butuan City"></div>
          <div><button class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save route</button></div>
        </form>
      </details>
    </div>
  </div>

  <div class="tt-card">
    @if($route)
      <div class="tt-card__head"><i class="bi bi-bus-front"></i><h3>Stops and fares ({{ $route->name }}, {{ $type }})</h3></div>
      <form method="POST" action="{{ route('company.routes.fares', $route->id) }}">
        @csrf @method('PUT')
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="tt-table-wrap">
          <table class="tt-table">
            <thead><tr><th>Stop / destination</th><th style="width:200px">Fare (₱)</th></tr></thead>
            <tbody>
              @foreach($stops as $i => $stop)
                <tr>
                  <td>{{ $stop->name }}{{ $i === 0 ? ' (origin)' : '' }}</td>
                  <td>
                    @if($i === 0)
                      –
                    @else
                      <input type="number" step="0.01" min="0" name="fares[{{ $stop->id }}]" class="tt-input" style="width:100%"
                             value="{{ old('fares.' . $stop->id, optional($stop->fares->first())->amount) }}" placeholder="0.00">
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="co-side-body"><button class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save fares</button></div>
      </form>
    @else
      <div class="tt-card__head"><i class="bi bi-bus-front"></i><h3>Stops and fares</h3></div>
      <p class="tt-empty">Add a route to start setting fares.</p>
    @endif
  </div>
</div>
@endsection