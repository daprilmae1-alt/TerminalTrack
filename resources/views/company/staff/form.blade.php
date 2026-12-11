@extends('layouts.company')
@section('title', $person ? 'Edit Driver / Conductor' : 'Add Driver / Conductor')

@section('content')
@include('company._banner', [
    'title' => $person ? 'Edit Driver / Conductor' : 'Add Driver / Conductor',
    'sub'   => $person ? 'Update the driver or conductor details.' : 'Register a new driver or conductor.',
])

<section class="co-card co-card--spaced co-form-card">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-person-plus"></i></span>
    <h3>{{ $person ? 'Edit Driver / Conductor' : 'Add Driver / Conductor' }}</h3>
  </div>

  <form method="POST" novalidate
        action="{{ $person ? route('company.staff.update', $person->id) : route('company.staff.store') }}">
    @csrf
    @if($person) @method('PUT') @endif

    <div class="co-form-grid">
      <div class="co-filter__field">
        <label>Full Name *</label>
        <input type="text" name="name" value="{{ old('name', $person->name ?? '') }}" placeholder="Enter full name">
        @error('name') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>License No.</label>
        <input type="text" name="license_no" value="{{ old('license_no', $person->license_no ?? '') }}" placeholder="Enter license number">
        @error('license_no') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Role *</label>
        <select name="role">
          <option value="">Select role</option>
          @foreach(['Driver', 'Conductor'] as $r)
            <option value="{{ $r }}" @selected(old('role', $person->role ?? '') === $r)>{{ $r }}</option>
          @endforeach
        </select>
        @error('role') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Status</label>
        <select name="status">
          @foreach(['active' => 'Active', 'inactive' => 'Inactive'] as $val => $label)
            <option value="{{ $val }}" @selected(old('status', $person->status ?? 'active') === $val)>{{ $label }}</option>
          @endforeach
        </select>
        @error('status') <small class="co-err">{{ $message }}</small> @enderror
      </div>

      <div class="co-filter__field">
        <label>Contact Number *</label>
        <input type="text" name="contact" value="{{ old('contact', $person->contact ?? '') }}" placeholder="Enter contact number">
        @error('contact') <small class="co-err">{{ $message }}</small> @enderror
      </div>
    </div>

    <div class="co-form-actions">
      <button type="submit" class="co-btn"><i class="bi bi-floppy"></i> {{ $person ? 'Save Changes' : 'Save Driver' }}</button>
      <a href="{{ route('company.staff.index') }}" class="co-btn co-btn--ghost">Cancel</a>
    </div>
  </form>
</section>
@endsection