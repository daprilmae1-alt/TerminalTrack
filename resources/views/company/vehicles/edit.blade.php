@extends('layouts.company')
@section('title', 'Edit Vehicle')

@section('content')
@include('company._banner', [
    'title' => 'Edit Vehicle',
    'sub'   => 'Update vehicle information.',
])

<section class="tt-card co-form-card co-card--spaced">
  <div class="tt-card__head">
    <i class="bi bi-bus-front"></i>
    <h3>Edit Vehicle</h3>
  </div>

  <form method="POST" action="{{ route('company.vehicles.update', $vehicle->id) }}" novalidate>
    @csrf
    @method('PUT')
    @include('company.vehicles.form', ['vehicle' => $vehicle])

    <div class="tt-form-actions tt-form-actions--split">
      <a href="{{ route('company.vehicles.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
      <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Update Vehicle</button>
    </div>
  </form>
</section>
@endsection