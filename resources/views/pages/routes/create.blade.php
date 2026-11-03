@extends('layouts.app')

@section('title', 'Add New Route')

@section('content')
    <x-page-banner title="Add New Route" subtitle="Create a new route for the terminal." image="bus-blue.jpg" />

    <form method="POST" action="{{ Route::has('routes.store') ? route('routes.store') : '#' }}" novalidate>
        @csrf

        <x-card title="Route Details" icon="bi-bus-front">
            <div class="tt-form-grid tt-form-grid--2">

                {{-- Route Name (full width) --}}
                <div class="tt-field span-full">
                    <label for="name">Route Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter route name"
                           class="tt-input @error('name') is-invalid @enderror">
                    @error('name') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Origin / Destination --}}
                <div class="tt-field">
                    <label for="origin">Origin</label>
                    <select id="origin" name="origin" class="tt-select @error('origin') is-invalid @enderror">
                        <option value="">Select origin</option>
                        @foreach (($terminals ?? ['Surigao', 'Butuan', 'Magpayang', 'Placer', 'Tandag', 'Davao']) as $terminal)
                            <option @selected(old('origin') === $terminal)>{{ $terminal }}</option>
                        @endforeach
                    </select>
                    @error('origin') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="destination">Destination</label>
                    <select id="destination" name="destination" class="tt-select @error('destination') is-invalid @enderror">
                        <option value="">Select destination</option>
                        @foreach (($terminals ?? ['Surigao', 'Butuan', 'Magpayang', 'Placer', 'Tandag', 'Davao']) as $terminal)
                            <option @selected(old('destination') === $terminal)>{{ $terminal }}</option>
                        @endforeach
                    </select>
                    @error('destination') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Distance / Estimated time --}}
                <div class="tt-field">
                    <label for="distance">Distance (km)</label>
                    <input type="number" step="0.1" min="0" id="distance" name="distance" value="{{ old('distance') }}"
                           placeholder="Enter distance" class="tt-input @error('distance') is-invalid @enderror">
                    @error('distance') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                <div class="tt-field">
                    <label for="duration">Estimated Time (hrs)</label>
                    <input type="number" step="0.1" min="0" id="duration" name="duration" value="{{ old('duration') }}"
                           placeholder="Enter duration" class="tt-input @error('duration') is-invalid @enderror">
                    @error('duration') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Status / Description --}}
                <div class="tt-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="tt-select">
                        <option @selected(old('status', 'Active') === 'Active')>Active</option>
                        <option @selected(old('status') === 'Inactive')>Inactive</option>
                    </select>
                </div>

                <div class="tt-field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="tt-textarea"
                              placeholder="Enter route description (optional)">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="tt-form-actions">
                <a href="{{ Route::has('routes.index') ? route('routes.index') : '#' }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save Route</button>
            </div>
        </x-card>
    </form>
@endsection