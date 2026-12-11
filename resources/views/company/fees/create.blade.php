@extends('layouts.company')
@section('title', 'Add Terminal Fee')

@section('content')
@include('company._banner', [
    'title' => 'Add Terminal Fee',
    'sub'   => 'Record a new fee for one of your vehicles and routes.',
])

<section class="tt-card co-form-card co-card--spaced">
  <div class="tt-card__head">
    <i class="bi bi-plus-circle"></i>
    <h3>New Terminal Fee</h3>
    <a href="{{ route('company.fees.index') }}" class="co-backlink"><i class="bi bi-arrow-left"></i> Back to Terminal Fees</a>
  </div>

  <form method="POST" action="{{ route('company.fees.store') }}" novalidate>
    @csrf

    <div class="tt-form-grid tt-fee-grid">

      <div class="tt-field">
        <label for="fee_date">Date &amp; Time</label>
        <input id="fee_date" name="fee_date" type="datetime-local"
               class="tt-input @error('fee_date') is-invalid @enderror"
               value="{{ old('fee_date', now()->format('Y-m-d\TH:i')) }}">
        @error('fee_date')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="fee_type">Fee Type</label>
        <select id="fee_type" name="fee_type" class="tt-select @error('fee_type') is-invalid @enderror">
          <option value="">Select fee type</option>
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(old('fee_type') === $t)>{{ $t }}</option>
          @endforeach
        </select>
        @error('fee_type')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="route">Route</label>
        <select id="route" name="route" class="tt-select @error('route') is-invalid @enderror">
          <option value="">Select route</option>
          @foreach($routes as $r)
            <option value="{{ $r }}" @selected(old('route') === $r)>{{ $r }}</option>
          @endforeach
        </select>
        @error('route')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="vehicle_id">Vehicle</label>
        <select id="vehicle_id" name="vehicle_id" class="tt-select @error('vehicle_id') is-invalid @enderror">
          <option value="">Select vehicle</option>
          @foreach($vehicles as $v)
            <option value="{{ $v->id }}" @selected((string) old('vehicle_id') === (string) $v->id)>
              {{ $v->plate_no ?: $v->name }}
            </option>
          @endforeach
        </select>
        @error('vehicle_id')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="amount">Amount</label>
        <div class="tt-input-icon">
          <i class="co-peso">₱</i>
          <input id="amount" name="amount" type="number" step="0.01" min="0"
                 class="tt-input @error('amount') is-invalid @enderror"
                 placeholder="Enter amount" value="{{ old('amount') }}">
        </div>
        @error('amount')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field">
        <label for="status">Status</label>
        <select id="status" name="status" class="tt-select @error('status') is-invalid @enderror">
          @foreach($statuses as $key => $label)
            <option value="{{ $key }}" @selected(old('status', 'pending') === $key)>{{ $label }}</option>
          @endforeach
        </select>
        @error('status')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="tt-field span-full">
        <label for="notes">Notes <small>(optional)</small></label>
        <textarea id="notes" name="notes" rows="3"
                  class="tt-textarea @error('notes') is-invalid @enderror"
                  placeholder="Add a note, such as a receipt number">{{ old('notes') }}</textarea>
        @error('notes')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

    </div>

    <div class="tt-form-actions tt-form-actions--start">
      <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save Fee</button>
      <a href="{{ route('company.fees.index') }}" class="tt-btn tt-btn--soft">Cancel</a>
    </div>
  </form>
</section>
@endsection