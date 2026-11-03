@extends('layouts.app')

@section('title', 'Add Trip')

@section('content')
    <x-page-banner title="Add Trip" subtitle="Create a new trip schedule for your routes." image="bus.jpg" />

    <form method="POST" action="{{ Route::has('schedule.trips.store') ? route('schedule.trips.store') : '#' }}" novalidate>
        @csrf

        <x-card title="Trip Information" icon="bi-bus-front">
            <div class="tt-form-grid tt-form-grid--2">

                {{-- Departure Time --}}
                <div class="tt-field">
                    <label for="time">Departure Time</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-clock"></i>
                        <select id="time" name="time" class="tt-select @error('time') is-invalid @enderror">
                            <option value="">Select departure time</option>
                            @foreach (($times ?? null) ?: collect(range(0, 35))->map(fn ($i) => \Carbon\Carbon::createFromTime(4, 0)->addMinutes($i * 30)->format('h:i A')) as $slot)
                                <option @selected(old('time') === $slot)>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('time') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Route --}}
                <div class="tt-field">
                    <label for="route">Route</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-geo-alt"></i>
                        <select id="route" name="route" class="tt-select @error('route') is-invalid @enderror">
                            <option value="">Select route</option>
                            @foreach (($routes ?? ['Surigao - Butuan', 'Surigao - Magpayang', 'Surigao - Placer', 'Surigao - Tandag', 'Surigao - Davao']) as $route)
                                <option @selected(old('route') === $route)>{{ $route }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('route') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Vehicle --}}
                <div class="tt-field">
                    <label for="vehicle">Vehicle</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-bus-front"></i>
                        <select id="vehicle" name="vehicle" class="tt-select @error('vehicle') is-invalid @enderror">
                            <option value="">Select vehicle</option>
                            @foreach (($vehicles ?? ['BUS-204', 'VAN-017', 'MB-006', 'MC-031', 'BUS-205', 'BUS-206']) as $vehicle)
                                <option @selected(old('vehicle') === $vehicle)>{{ $vehicle }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('vehicle') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Driver --}}
                <div class="tt-field">
                    <label for="driver">Driver</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-person"></i>
                        <select id="driver" name="driver" class="tt-select @error('driver') is-invalid @enderror">
                            <option value="">Select driver</option>
                            @foreach (($drivers ?? ['Juan Dela Cruz', 'Pedro Santos', 'Jose Reyes', 'Ana Mendoza', 'Maria Santos', 'Mark Torres']) as $driver)
                                <option @selected(old('driver') === $driver)>{{ $driver }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('driver') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Type --}}
                <div class="tt-field">
                    <label for="type">Type</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-bus-front"></i>
                        <select id="type" name="type" class="tt-select @error('type') is-invalid @enderror">
                            <option value="">Select trip type</option>
                            @foreach (($types ?? ['Bus', 'Van', 'Mini-bus', 'Multicab']) as $type)
                                <option @selected(old('type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('type') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Status --}}
                <div class="tt-field">
                    <label for="status">Status</label>
                    <div class="tt-input-icon">
                        <i class="bi bi-info-circle"></i>
                        <select id="status" name="status" class="tt-select">
                            @foreach (($statuses ?? ['On Queue', 'Pending', 'Loading', 'On Trip', 'Active']) as $status)
                                <option @selected(old('status', 'On Queue') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Notes (full width) --}}
                <div class="tt-field span-full">
                    <label for="notes"><i class="bi bi-journal-text"></i> Notes <small>(Optional)</small></label>
                    <textarea id="notes" name="notes" class="tt-textarea"
                              placeholder="Add any notes about this trip...">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Same footer as Add New Route: Cancel (left) | Save (right) --}}
            <div class="tt-form-actions">
                <a href="{{ route('schedule.trips') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save Trip</button>
            </div>
        </x-card>
    </form>
@endsection