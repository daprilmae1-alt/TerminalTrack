@extends('layouts.company')
@section('title', 'Vehicle Registration')

@section('content')
@include('company._banner', [
    'title' => 'Add New Vehicle',
    'sub'   => 'Create a new vehicle record.',
])

<section class="tt-card co-form-card co-card--spaced">
  <div class="tt-card__head">
    <i class="bi bi-bus-front"></i>
    <h3>Add Vehicle</h3>
  </div>

  <form method="POST" action="{{ route('company.vehicles.store') }}" novalidate>
    @csrf
    @include('company.vehicles.form', ['vehicle' => null])

    <div class="tt-form-actions tt-form-actions--split">
      <a href="{{ route('company.vehicles.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
      <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save Vehicle</button>
    </div>
  </form>
</section>
@endsection