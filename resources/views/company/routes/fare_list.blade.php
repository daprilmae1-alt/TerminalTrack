@extends('layouts.company')
@section('title', 'Fare List')

@section('content')
@include('company._banner', ['title' => 'Fare List', 'sub' => 'All fares per route, stop and vehicle type.'])

{{-- Filters --}}
<form method="GET" action="{{ route('company.routes.fare-list') }}" class="tt-card co-rp-filter co-card--spaced">
  <div class="co-rp-filter__row co-rp-filter__row--3">
    <div class="tt-field">
      <label for="route">Route</label>
      <select id="route" name="route" class="tt-select" onchange="this.form.submit()">
        <option value="all" @selected($routeId === 'all')>All Routes</option>
        @foreach($routes as $r)
          <option value="{{ $r->id }}" @selected($routeId === (string) $r->id)>{{ $r->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="tt-field">
      <label for="type">Vehicle type</label>
      <select id="type" name="type" class="tt-select" onchange="this.form.submit()">
        <option value="all" @selected($type === 'all')>All Types</option>
        @foreach($allTypes as $t)
          <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>

    <div class="tt-field" style="justify-content:flex-end">
      <label>&nbsp;</label>
      <a href="{{ route('company.routes.index') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-circle"></i> Add / edit fares</a>
    </div>
  </div>
</form>

{{-- ONE list only --}}
<section class="tt-card co-card--spaced">
  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Route</th>
          @foreach($types as $t)
            <th>{{ $t }} fare</th>
          @endforeach
          <th style="width:340px">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($shown as $r)
          @php $dest = $r->stops->last(); @endphp
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <strong>{{ $r->name }}</strong>
              @if($r->distance_km)<small class="co-muted"> · {{ number_format($r->distance_km) }} km</small>@endif
            </td>
            @foreach($types as $t)
              @php $amount = optional(optional($dest)->fares->firstWhere('vehicle_type', $t))->amount; @endphp
              <td>
                @if($amount !== null && $amount !== '')
                  <strong>₱{{ number_format($amount, 2) }}</strong>
                @else
                  <span class="co-muted">Not set</span>
                @endif
              </td>
            @endforeach
            <td>
              <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <a href="{{ route('company.routes.fare-show', $r->id) }}"
                   style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;font-size:14px;font-weight:600;border-radius:8px;background:#0d6efd;color:#fff;text-decoration:none">
                  <i class="bi bi-eye"></i> View
                </a>

                <a href="{{ route('company.routes.index', ['route' => $r->id]) }}"
                   style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;font-size:14px;font-weight:600;border-radius:8px;background:#f59e0b;color:#fff;text-decoration:none">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>

                <form method="POST" action="{{ route('company.routes.manage.destroy', $r->id) }}"
                      onsubmit="return confirm('Delete this route and its fares?')" style="margin:0">
                  @csrf @method('DELETE')
                  <button type="submit"
                          style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;font-size:14px;font-weight:600;border:0;border-radius:8px;background:#dc3545;color:#fff;cursor:pointer">
                    <i class="bi bi-trash"></i> Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="{{ 3 + count($types) }}" class="tt-empty">
              No routes yet. <a href="{{ route('company.routes.create') }}">Add a route</a> first.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection