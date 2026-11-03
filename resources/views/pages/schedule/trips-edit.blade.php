@extends('layouts.app')

@section('title', 'Edit Trip')

@section('content')
    <x-page-banner title="Edit Trip" subtitle="Update scheduled trip information." />

    {{-- BREADCRUMB --}}
    <nav class="et-crumbs">
        <a href="#">Schedule</a>
        <span>/</span>
        <a href="{{ route('schedule.trips') }}">Trip Schedule</a>
        <span>/</span>
        <strong>Edit Trip</strong>
    </nav>

    @if ($errors->any())
        <div class="et-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('schedule.trips.update', $trip['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Trip Information" icon="bi-calendar3">
            <div class="et-grid">

                {{-- Departure Time --}}
                <div class="tt-field">
                    <label for="departure_time">Departure Time</label>
                    <div class="et-input">
                        <i class="bi bi-clock"></i>
                        <input type="time" id="departure_time" name="departure_time" class="tt-input"
                               value="{{ old('departure_time', $trip['departure_time']) }}">
                    </div>
                </div>

                {{-- Vehicle Type --}}
                <div class="tt-field">
                    <label for="vehicle_type">Vehicle Type</label>
                    <div class="et-input">
                        <i class="bi bi-bus-front"></i>
                        <select id="vehicle_type" name="vehicle_type" class="tt-select">
                            @foreach ($vehicleTypes as $t)
                                <option value="{{ $t }}" @selected(old('vehicle_type', $trip['vehicle_type']) === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Route --}}
                <div class="tt-field">
                    <label for="route">Route</label>
                    <div class="et-input">
                        <i class="bi bi-bus-front"></i>
                        <select id="route" name="route" class="tt-select">
                            <option value="">Select route</option>
                            @foreach ($routes as $r)
                                <option value="{{ $r }}" @selected(old('route', $trip['route']) === $r)>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Trip Date --}}
                <div class="tt-field">
                    <label for="trip_date">Trip Date</label>
                    <div class="et-input">
                        <i class="bi bi-calendar-event"></i>
                        <input type="date" id="trip_date" name="trip_date" class="tt-input"
                               value="{{ old('trip_date', $trip['trip_date']) }}">
                    </div>
                </div>

                {{-- Vehicle --}}
                <div class="tt-field">
                    <label for="vehicle">Vehicle</label>
                    <div class="et-input">
                        <i class="bi bi-bus-front"></i>
                        <select id="vehicle" name="vehicle" class="tt-select">
                            <option value="">Select vehicle</option>
                            @foreach ($vehicles as $v)
                                <option value="{{ $v }}" @selected(old('vehicle', $trip['vehicle']) === $v)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Status --}}
                <div class="tt-field">
                    <label for="status">Status</label>
                    <div class="et-input">
                        <i class="bi bi-activity"></i>
                        <select id="status" name="status" class="tt-select">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected(old('status', $trip['status']) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Driver --}}
                <div class="tt-field">
                    <label for="driver">Driver</label>
                    <div class="et-input">
                        <i class="bi bi-person"></i>
                        <select id="driver" name="driver" class="tt-select">
                            <option value="">Select driver</option>
                            @foreach ($drivers as $d)
                                <option value="{{ $d }}" @selected(old('driver', $trip['driver']) === $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div></div>

                {{-- Remarks --}}
                <div class="tt-field et-span2">
                    <label for="remarks">Remarks</label>
                    <div class="et-input et-input--area">
                        <i class="bi bi-chat-square-text"></i>
                        <textarea id="remarks" name="remarks" rows="3" class="tt-input"
                                  placeholder="Enter additional details (optional)">{{ old('remarks', $trip['remarks']) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="et-actions">
                <a href="{{ route('schedule.trips') }}" class="tt-btn et-cancel">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-floppy"></i> Save Changes
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .et-crumbs { display: flex; gap: .5rem; align-items: center; margin: 1rem 0; font-size: 1.05rem; }
        .et-crumbs a { color: #0a5bd3; text-decoration: none; }
        .et-crumbs span { color: #8a97a8; }
        .et-crumbs strong { color: #0a3d8f; }

        .et-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .et-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }

        .et-input { position: relative; }
        .et-input > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #0a5bd3; font-size: 1.15rem; pointer-events: none; z-index: 1; }
        .et-input .tt-input, .et-input .tt-select { width: 100%; padding-left: 2.8rem; }
        .et-input--area > i { top: 18px; transform: none; }
        .et-input--area textarea { resize: vertical; min-height: 90px; }

        .et-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e3ebf7; }
        .et-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .et-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .et-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .et-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .et-grid { grid-template-columns: 1fr; }
            .et-span2 { grid-column: auto; }
        }
    </style>
@endsection