@extends('layouts.company')
@section('title', 'Add Route')

@section('content')
@include('company._banner', ['title' => 'Add Route', 'sub' => 'Register a new route with its stops. You can set the fares after saving.'])

<section class="tt-card co-card--spaced" style="max-width:820px;margin-left:auto;margin-right:auto">
  <div class="tt-card__head"><i class="bi bi-signpost-split"></i><h3>Route details</h3></div>

  <form method="POST" action="{{ route('company.routes.store') }}" class="co-stack" novalidate>
    @csrf

    <div class="tt-field">
      <label for="origin">Origin</label>
      <input id="origin" name="origin" class="tt-input @error('origin') is-invalid @enderror" value="{{ old('origin') }}" placeholder="e.g. Surigao City">
      @error('origin')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="stops">Stops in between <small>(one per line, in order)</small></label>
      <textarea id="stops" name="stops" rows="5" class="tt-textarea @error('stops') is-invalid @enderror" placeholder="Bad-as&#10;Placer&#10;Magpayang">{{ old('stops') }}</textarea>
      @error('stops')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="destination">Destination</label>
      <input id="destination" name="destination" class="tt-input @error('destination') is-invalid @enderror" value="{{ old('destination') }}" placeholder="e.g. Mainit">
      @error('destination')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="distance_km">Distance (km) <small>(optional)</small></label>
      <input id="distance_km" name="distance_km" type="number" min="1" class="tt-input @error('distance_km') is-invalid @enderror" value="{{ old('distance_km') }}">
      @error('distance_km')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="status">Status</label>
      <select id="status" name="status" class="tt-select">
        @foreach($statuses as $val => $label)
          <option value="{{ $val }}" @selected(old('status', 'active') === $val)>{{ $label }}</option>
        @endforeach
      </select>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save route</button>
      <a href="{{ route('company.routes.manage') }}" class="tt-btn tt-btn--soft">Cancel</a>
    </div>
  </form>
</section>
@endsection