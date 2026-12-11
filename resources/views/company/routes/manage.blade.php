@extends('layouts.company')
@section('title', 'Routes')

@section('content')
@include('company._banner', ['title' => 'Routes', 'sub' => 'Manage and view all bus routes.'])

<form method="GET" action="{{ route('company.routes.manage') }}" class="co-card co-card--spaced co-filter co-filter--2">
  <div class="co-filter__field">
    <label for="f-name">Route Name</label>
    <input id="f-name" type="text" name="name" value="{{ $name }}" placeholder="Search route name..." autocomplete="off">
  </div>

  <div class="co-filter__field">
    <label for="f-status">Status</label>
    <select id="f-status" name="status">
      <option value="">All Status</option>
      @foreach($statuses as $val => $label)
        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
      @endforeach
    </select>
  </div>

  <div class="co-filter__actions">
    <button type="submit" class="co-btn co-filter__btn"><i class="bi bi-search"></i> Search</button>
    @if($name !== '' || $status !== '')
      <a href="{{ route('company.routes.manage') }}" class="co-link">Clear</a>
    @endif
  </div>
</form>

<section class="co-card co-card--spaced">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-signpost-split"></i></span>
    <h3>Routes</h3>
    <div class="co-tools">
            <a href="{{ route('company.routes.create') }}" class="co-btn"><i class="bi bi-plus-lg"></i> Add Route</a>
    </div>
  </div>

  <div class="co-table-wrap">
    <table class="co-table co-table--light co-table--lg">
      <thead>
        <tr>
          <th>#</th><th>Route Name</th><th>Origin</th><th>Destination</th>
          <th>Distance</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($routes as $r)
          <tr>
            <td class="co-num">{{ $loop->iteration }}</td>
            <td>{{ $r->name }}</td>
            <td>{{ $r->origin }}</td>
            <td>{{ $r->destination }}</td>
            <td>{{ $r->distance_km ? number_format($r->distance_km) . ' km' : '—' }}</td>
            <td>
              <span class="co-pill co-pill--soft-{{ ($r->status ?? 'active') === 'active' ? 'green' : 'red' }}">
                {{ ucfirst($r->status ?? 'active') }}
              </span>
            </td>
            <td>
              <div class="co-actions">
                <a class="co-btn co-btn--sm" href="{{ route('company.routes.manage.edit', $r->id) }}">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>

                <form method="POST" action="{{ route('company.routes.manage.destroy', $r->id) }}"
                      onsubmit="return confirm('Delete route {{ addslashes($r->name) }}? This cannot be undone.');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="co-btn co-btn--sm co-btn--danger">
                    <i class="bi bi-trash"></i> Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="co-empty co-empty--blue">
              @if($name !== '' || $status !== '')
                No routes match your search.
              @else
                No routes yet. <a href="{{ route('company.routes.manage.create') }}">Add your first route</a>.
              @endif
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection