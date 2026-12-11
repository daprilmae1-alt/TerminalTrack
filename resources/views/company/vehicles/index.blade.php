@extends('layouts.company')
@section('title', 'My Vehicles')

@section('content')
@include('company._banner', [
    'title' => 'My Vehicles',
    'sub'   => 'Manage your vehicles and keep track of their details and status.',
])

{{-- ===== Search card (babaw sa My vehicles box) ===== --}}
<form method="GET" action="{{ route('company.vehicles.index') }}" class="co-card co-card--spaced co-filter">
  <div class="co-filter__field">
    <label for="f-plate">Search vehicle plate no...</label>
    <input id="f-plate" type="text" name="plate" value="{{ $plate }}" placeholder="Enter plate number" autocomplete="off">
  </div>

  <div class="co-filter__field">
    <label for="f-type">Vehicle Type</label>
    <select id="f-type" name="type">
      <option value="">All Types</option>
      @foreach($types as $t)
        <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
      @endforeach
    </select>
  </div>

  <div class="co-filter__field">
    <label for="f-status">Status</label>
    <select id="f-status" name="status">
      <option value="">All Status</option>
      @foreach(['active' => 'Active', 'inactive' => 'Inactive', 'maintenance' => 'Maintenance'] as $val => $label)
        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
      @endforeach
    </select>
  </div>

  <div class="co-filter__actions">
    <button type="submit" class="co-btn co-filter__btn">
      <i class="bi bi-search"></i> Search
    </button>
    @if($plate !== '' || $type !== '' || $status !== '')
      <a href="{{ route('company.vehicles.index') }}" class="co-link">Clear</a>
    @endif
  </div>
</form>

{{-- ===== My vehicles box ===== --}}
<section class="co-card co-card--spaced">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-bus-front"></i></span>
    <h3>My vehicles</h3>

    <div class="co-tools">
      <a href="{{ route('company.vehicles.create') }}" class="co-btn">
        <i class="bi bi-plus-circle"></i> Register vehicle
      </a>
    </div>
  </div>

  <div class="co-table-wrap">
    <table class="co-table co-table--light co-table--lg">
      <thead>
        <tr>
          <th>Name</th>
          <th>Plate</th>
          <th>Type</th>
          <th>Seats</th>
          <th>Status</th>
          <th class="ta-c">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vehicles as $v)
          <tr>
            <td>{{ $v->name }}</td>
            <td>{{ $v->plate_no ?: '—' }}</td>
            <td>{{ $v->type }}</td>
            <td>{{ $v->seats }}</td>
            <td>@include('company._badge', ['s' => $v->status ?? 'active'])</td>
            <td class="ta-c">
              <div style="display:inline-flex;gap:6px;align-items:center">
                <a class="co-btn co-btn--sm" href="{{ route('company.vehicles.edit', $v->id) }}">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form method="POST" action="{{ route('company.vehicles.destroy', $v->id) }}" style="margin:0"
                      onsubmit="return confirm('Delete {{ addslashes($v->name) }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="co-btn co-btn--sm" style="background:#ef4444;color:#fff;border:0">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="co-empty co-empty--blue">
              @if($plate !== '' || $type !== '' || $status !== '')
                No vehicles match your search.
              @else
                No vehicles yet. <a href="{{ route('company.vehicles.create') }}">Register your first unit</a>.
              @endif
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection