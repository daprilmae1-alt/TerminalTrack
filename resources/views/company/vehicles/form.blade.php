{{-- Shared by create + edit. $vehicle is null on create. --}}
@php
    $v = $vehicle ?? null;
    $val = fn ($key, $default = '') => old($key, $v?->{$key} ?? $default);
@endphp

<div class="tt-form-grid tt-form-grid--2">

  <div class="tt-field">
    <label for="plate_no">Plate No.*</label>
    <input id="plate_no" name="plate_no" type="text" class="tt-input @error('plate_no') is-invalid @enderror"
           placeholder="Enter plate number" value="{{ $val('plate_no') }}">
    @error('plate_no')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="type">Type*</label>
    <select id="type" name="type" class="tt-select @error('type') is-invalid @enderror">
      <option value="">Select vehicle type</option>
      @foreach($types as $t)
        <option value="{{ $t }}" @selected($val('type') === $t)>{{ $t }}</option>
      @endforeach
    </select>
    @error('type')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="make_model">Make / Model*</label>
    <input id="make_model" name="make_model" type="text" class="tt-input @error('make_model') is-invalid @enderror"
           placeholder="Enter make or model" value="{{ $val('make_model') }}">
    @error('make_model')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="seats">Capacity*</label>
    <input id="seats" name="seats" type="number" min="1" max="100" class="tt-input @error('seats') is-invalid @enderror"
           placeholder="Enter capacity" value="{{ $val('seats') }}">
    @error('seats')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="year_manufactured">Year Manufactured*</label>
    <select id="year_manufactured" name="year_manufactured" class="tt-select @error('year_manufactured') is-invalid @enderror">
      <option value="">Select year</option>
      @foreach($years as $y)
        <option value="{{ $y }}" @selected((string) $val('year_manufactured') === (string) $y)>{{ $y }}</option>
      @endforeach
    </select>
    @error('year_manufactured')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="fuel_type">Fuel Type*</label>
    <select id="fuel_type" name="fuel_type" class="tt-select @error('fuel_type') is-invalid @enderror">
      <option value="">Select fuel type</option>
      @foreach($fuels as $f)
        <option value="{{ $f }}" @selected($val('fuel_type') === $f)>{{ $f }}</option>
      @endforeach
    </select>
    @error('fuel_type')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="status">Status*</label>
    <select id="status" name="status" class="tt-select @error('status') is-invalid @enderror">
      @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected($val('status', 'active') === $key)>{{ $label }}</option>
      @endforeach
    </select>
    @error('status')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field">
    <label for="route">Route Assigned</label>
    <select id="route" name="route" class="tt-select @error('route') is-invalid @enderror">
      <option value="">Select route</option>
      @foreach($routes as $r)
        <option value="{{ $r }}" @selected($val('route') === $r)>{{ $r }}</option>
      @endforeach
    </select>
    @error('route')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

  <div class="tt-field span-full">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" class="tt-textarea @error('description') is-invalid @enderror"
              placeholder="Enter additional details (optional)">{{ $val('description') }}</textarea>
    @error('description')<span class="tt-error">{{ $message }}</span>@enderror
  </div>

</div>