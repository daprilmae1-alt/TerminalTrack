@extends('layouts.app')

@section('title', 'Add Vehicle')

@section('content')
    @php
        // Fallbacks so the page works even if the controller doesn't pass these yet
        $types     = $types     ?? ['Bus', 'Mini-bus', 'Van'];
        $fuelTypes = $fuelTypes ?? ['Diesel', 'Gasoline', 'Electric', 'Hybrid'];
        $routes    = $routes    ?? ['Manila - Baguio', 'Cebu - Davao', 'Iloilo - Bacolod', 'Davao - Tagum', 'Baguio - La Union', 'Manila - Dagupan'];
        $years     = range((int) date('Y'), (int) date('Y') - 30);
    @endphp

    <x-page-banner title="Add New Vehicle" subtitle="Create a new vehicle record." image="vehicle.jpg" />

    <div class="tt-card">
        <div class="tt-card__head">
            <i class="bi bi-bus-front"></i>
            <h3>Add Vehicle</h3>
        </div>

        <form method="POST" action="{{ route('vehicles.store') }}">
            @csrf

            <div class="tt-form-grid tt-form-grid--2">

                {{-- Plate No. --}}
                <div class="tt-field">
                    <label for="plate_no">Plate No.*</label>
                    <input type="text" id="plate_no" name="plate_no"
                           class="tt-input @error('plate_no') is-invalid @enderror"
                           placeholder="Enter plate number" value="{{ old('plate_no') }}" required>
                    @error('plate_no') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Type --}}
                <div class="tt-field">
                    <label for="type">Type*</label>
                    <select id="type" name="type" class="tt-select @error('type') is-invalid @enderror" required>
                        <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select vehicle type</option>
                        @foreach ($types as $t)
                            <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Make / Model --}}
                <div class="tt-field">
                    <label for="make_model">Make / Model*</label>
                    <input type="text" id="make_model" name="make_model"
                           class="tt-input @error('make_model') is-invalid @enderror"
                           placeholder="Enter make or model" value="{{ old('make_model') }}" required>
                    @error('make_model') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Capacity --}}
                <div class="tt-field">
                    <label for="capacity">Capacity*</label>
                    <input type="number" min="1" id="capacity" name="capacity"
                           class="tt-input @error('capacity') is-invalid @enderror"
                           placeholder="Enter capacity" value="{{ old('capacity') }}" required>
                    @error('capacity') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Year Manufactured --}}
                <div class="tt-field">
                    <label for="year">Year Manufactured*</label>
                    <select id="year" name="year" class="tt-select @error('year') is-invalid @enderror" required>
                        <option value="" disabled {{ old('year') ? '' : 'selected' }}>Select year</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" {{ (string) old('year') === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                    @error('year') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Fuel Type --}}
                <div class="tt-field">
                    <label for="fuel_type">Fuel Type*</label>
                    <select id="fuel_type" name="fuel_type" class="tt-select @error('fuel_type') is-invalid @enderror" required>
                        <option value="" disabled {{ old('fuel_type') ? '' : 'selected' }}>Select fuel type</option>
                        @foreach ($fuelTypes as $f)
                            <option value="{{ $f }}" {{ old('fuel_type') === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                    @error('fuel_type') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Status --}}
                @php $statusValue = old('status', 'Active'); @endphp
                <div class="tt-field">
                    <label for="status">Status*</label>
                    <select id="status" name="status" class="tt-select @error('status') is-invalid @enderror" required>
                        @foreach (['Active', 'Inactive', 'Maintenance'] as $s)
                            <option value="{{ $s }}" {{ $statusValue === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Route Assigned --}}
                <div class="tt-field">
                    <label for="route_assigned">Route Assigned</label>
                    <select id="route_assigned" name="route_assigned" class="tt-select @error('route_assigned') is-invalid @enderror">
                        <option value="" {{ old('route_assigned') ? '' : 'selected' }}>Select route</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r }}" {{ old('route_assigned') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                    @error('route_assigned') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Description --}}
                <div class="tt-field span-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="tt-textarea @error('description') is-invalid @enderror"
                              placeholder="Enter additional details (optional)">{{ old('description') }}</textarea>
                    @error('description') <span class="tt-error">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Buttons: Cancel (left) | Save (right) --}}
            <div class="tt-form-actions">
                <a href="{{ route('vehicles.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-save"></i> Save Vehicle
                </button>
            </div>
        </form>
    </div>
@endsection