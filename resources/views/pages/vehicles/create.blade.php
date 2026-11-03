@extends('layouts.app')

@section('title', 'Vehicle Registration')

@section('content')
    <x-page-banner title="Vehicle Registration" subtitle="Register a new vehicle to the terminal fleet." />

    <form method="POST" action="{{ route('vehicles.store') }}" novalidate>
        @csrf

        <x-card title="Vehicle Registration" icon="bi-bus-front">
            <div class="tt-form-grid">
                <div class="tt-field">
                    <label for="plate_no">Plate No.*</label>
                    <input type="text" id="plate_no" name="plate_no" value="{{ old('plate_no') }}" placeholder="Enter plate number"
                           class="tt-input @error('plate_no') is-invalid @enderror">
                    @error('plate_no') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="type">Type*</label>
                    <select id="type" name="type" class="tt-select @error('type') is-invalid @enderror">
                        <option value="">Select vehicle type</option>
                        @foreach ($types as $type)
                            <option @selected(old('type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="capacity">Capacity*</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" placeholder="Enter capacity"
                           class="tt-input @error('capacity') is-invalid @enderror">
                    @error('capacity') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="model">Model*</label>
                    <input type="text" id="model" name="model" value="{{ old('model') }}" placeholder="Enter model"
                           class="tt-input @error('model') is-invalid @enderror">
                    @error('model') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="year">Year Manufactured*</label>
                    <select id="year" name="year" class="tt-select @error('year') is-invalid @enderror">
                        <option value="">Select year</option>
                        @foreach ($years as $year)
                            <option @selected((string) old('year') === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                    @error('year') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="fuel">Fuel Type*</label>
                    <select id="fuel" name="fuel" class="tt-select @error('fuel') is-invalid @enderror">
                        <option value="">Select fuel type</option>
                        @foreach ($fuels as $fuel)
                            <option @selected(old('fuel') === $fuel)>{{ $fuel }}</option>
                        @endforeach
                    </select>
                    @error('fuel') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="owner">Owner*</label>
                    <input type="text" id="owner" name="owner" value="{{ old('owner') }}" placeholder="Enter owner name"
                           class="tt-input @error('owner') is-invalid @enderror">
                    @error('owner') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="owner_contact">Owner Contact No.*</label>
                    <input type="text" id="owner_contact" name="owner_contact" value="{{ old('owner_contact') }}" placeholder="Enter contact number"
                           class="tt-input @error('owner_contact') is-invalid @enderror">
                    @error('owner_contact') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="registration_date">Registration Date*</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-calendar3"></i>
                        <input type="text" id="registration_date" name="registration_date" value="{{ old('registration_date') }}"
                               placeholder="Select registration date" data-datepicker
                               class="tt-input @error('registration_date') is-invalid @enderror">
                    </div>
                    @error('registration_date') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field span-1">
                    <label for="status">Status*</label>
                    <select id="status" name="status" class="tt-select">
                        <option @selected(old('status', 'Active') === 'Active')>Active</option>
                        <option @selected(old('status') === 'Inactive')>Inactive</option>
                    </select>
                </div>

                <div class="tt-field span-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="tt-textarea" placeholder="Enter additional details (optional)">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="tt-form-actions">
                <a href="{{ route('vehicles.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Register Vehicle</button>
            </div>
        </x-card>
    </form>
@endsection
