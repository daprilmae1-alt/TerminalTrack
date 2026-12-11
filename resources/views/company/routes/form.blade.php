@extends('layouts.company')
@section('title', $route ? 'Edit Route' : 'Add Route')

@section('content')
@include('company._banner', [
    'title' => $route ? 'Edit Route' : 'Add Route',
    'sub'   => $route ? 'Update the route details.' : 'Register a new bus route.',
])

<section class="co-card co-card--spaced co-form-card">
  <form method="POST"
        action="{{ $route ? route('company.routes.manage.update', $route->id) : route('company.routes.manage.store') }}"
        novalidate>
    @csrf
    @if($route) @method('PUT') @endif

    <div class="co-form-grid">
      <div class="co-filter__field">
        <label>Origin</label>
        <input type="text" name="origin" value="{{ old('origin', $route->origin ?? '') }}" placeholder="e.g. Surigao City">
        @error('origin') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Destination</label>
        <input type="text" name="destination" value="{{ old('destination', $route->destination ?? '') }}" placeholder="e.g. Butuan City">
        @error('destination') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Distance (km)</label>
        <input type="number" name="distance_km" min="1" value="{{ old('distance_km', $route->distance_km ?? '') }}">
        @error('distance_km') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Status</label>
        <select name="status">
          @foreach($statuses as $val => $label)
            <option value="{{ $val }}" @selected(old('status', $route->status ?? 'active') === $val)>{{ $label }}</option>
          @endforeach
        </select>
        @error('status') <small class="co-err">{{ $message }}</small> @enderror
      </div>
    </div>

    <div class="co-form-actions">
      <button type="submit" class="co-btn">Save</button>
      <a href="{{ route('company.routes.manage') }}" class="co-btn co-btn--ghost">Cancel</a>
    </div>
  </form>
</section>
@endsection