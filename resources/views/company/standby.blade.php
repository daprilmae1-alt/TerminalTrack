@extends('layouts.company')
@section('title', 'Standby & Boarding')

@section('content')
@include('company._banner', ['title' => 'Standby & Boarding', 'sub' => 'Manage the standby list and boarding schedule for your routes.'])

<div class="tt-card">
  <div class="tt-card__head">
    <i class="bi bi-people"></i><h3>Standby & Boarding</h3>
    @if($routes->count())
      <form method="GET" action="{{ route('company.standby.index') }}" class="tt-card__tools">
        <select name="route" class="tt-select" onchange="this.form.submit()">
          <option value="all" @selected($selected === 'all')>All Routes</option>
          @foreach($routes as $r)
            <option value="{{ $r->id }}" @selected($route && $route->id === $r->id)>{{ $r->name }}</option>
          @endforeach
        </select>
      </form>
    @endif
  </div>

  @if($routes->count())
    <div class="co-queue-head">Loading queue – {{ $routeLabel }}</div>
    <div class="tt-table-wrap">
      <table class="tt-table">
        <thead>
          <tr>
            <th>#</th>
            @if(!$route)<th>Route</th>@endif
            <th>Unit</th>
            <th>Driver / Conductor</th>
            <th>Seats filled</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($queue as $i => $trip)
            @php
              $people    = $crew->get($trip->vehicle_id, collect());
              $driver    = optional(optional($people->first(fn ($a) => optional($a->staff)->role === 'Driver'))->staff)->name ?? '—';
              $conductor = optional(optional($people->first(fn ($a) => optional($a->staff)->role === 'Conductor'))->staff)->name ?? '—';
              $next = ['scheduled' => ['standby', 'Mark standby'], 'standby' => ['about_to_depart', 'About to depart'], 'about_to_depart' => ['departed', 'Mark departed']][$trip->status] ?? null;
            @endphp
            <tr>
              <td>{{ $i + 1 }}</td>
              @if(!$route)<td>{{ $trip->route ?? '—' }}</td>@endif
              <td>{{ $trip->vehicle->name ?? '—' }}<br><small class="co-muted">{{ \Carbon\Carbon::parse($trip->departure_time)->format('g:i A') }}</small></td>
              <td>{{ $driver }} / {{ $conductor }}</td>
              <td>{{ $filled[$trip->id] ?? 0 }} / {{ $trip->vehicle->seats ?? '—' }}</td>
              <td>@include('company._badge', ['s' => $trip->status])</td>
              <td>
                <div class="tt-actions">
                  <a class="tt-icon-btn tt-icon-btn--light" href="{{ route('company.standby.manifest', $trip->id) }}"><i class="bi bi-list-ul"></i> Manifest</a>
                  @if($next)
                    <form method="POST" action="{{ route('company.standby.transition', $trip->id) }}">
                      @csrf <input type="hidden" name="action" value="{{ $next[0] }}">
                      <button class="tt-icon-btn">{{ $next[1] }}</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="{{ $route ? 6 : 7 }}" class="tt-empty">No units in the queue {{ $route ? 'for this route' : '' }} today.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <p class="co-note">Queue position follows the time a unit is marked standby.</p>
  @else
    <p class="tt-empty">Add a route first (Routes & Fares) to build a loading queue.</p>
  @endif
</div>
@endsection