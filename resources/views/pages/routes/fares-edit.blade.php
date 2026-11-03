@extends('layouts.app')

@section('title', 'Edit Fare')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ef-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.fares') }}">Fare Management</a>
        <span>/</span>
        <strong>Edit Fare</strong>
    </nav>

    <x-page-banner title="Edit Fare" subtitle="Update fare information for this route and vehicle type." />

    @if ($errors->any())
        <div class="ef-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('routes.fares.update', $fare['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Fare Information" icon="bi-currency-dollar">
            <div class="ef-grid">

                <div class="tt-field">
                    <label for="route">Route <span class="ef-req">*</span></label>
                    <select id="route" name="route" class="tt-select">
                        <option value="">Select route</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r }}" @selected(old('route', $fare['route']) === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="vehicle_type">Vehicle Type <span class="ef-req">*</span></label>
                    <select id="vehicle_type" name="vehicle_type" class="tt-select">
                        @foreach ($vehicleTypes as $t)
                            <option value="{{ $t }}" @selected(old('vehicle_type', $fare['vehicle_type']) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="base_fare">Base Fare <span class="ef-req">*</span></label>
                    <div class="ef-money">
                        <span class="ef-peso">₱</span>
                        <input type="number" min="0" step="0.01" id="base_fare" name="base_fare" class="tt-input"
                               value="{{ old('base_fare', number_format($fare['base_fare'], 2, '.', '')) }}">
                    </div>
                </div>

                <div class="tt-field">
                    <label for="status">Status <span class="ef-req">*</span></label>
                    <select id="status" name="status" class="tt-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $fare['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field ef-span2">
                    <label for="additional_fare">Additional Fare</label>
                    <div class="ef-money">
                        <span class="ef-peso">₱</span>
                        <input type="number" min="0" step="0.01" id="additional_fare" name="additional_fare" class="tt-input"
                               value="{{ old('additional_fare', number_format($fare['additional_fare'], 2, '.', '')) }}">
                    </div>
                </div>

                <div class="tt-field ef-span2">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="tt-input"
                              placeholder="Enter notes (optional)">{{ old('notes', $fare['notes']) }}</textarea>
                </div>
            </div>

            <div class="ef-actions">
                <small class="ef-note">Fields marked <span class="ef-req">*</span> are required.</small>
                <div class="ef-buttons">
                    <a href="{{ route('routes.fares') }}" class="tt-btn ef-cancel">Cancel</a>
                    <button type="submit" class="tt-btn tt-btn--primary">
                        <i class="bi bi-floppy"></i> Save Changes
                    </button>
                </div>
            </div>
        </x-card>
    </form>

    <style>
        .ef-crumbs { display: flex; gap: .5rem; align-items: center; margin: 0 0 1rem; font-size: 1.05rem; }
        .ef-crumbs a { color: #0a5bd3; text-decoration: none; }
        .ef-crumbs span { color: #8a97a8; }
        .ef-crumbs strong { color: #1f2d3d; font-weight: 500; }

        .ef-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .ef-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }
        .ef-req { color: #d92d20; }

        .ef-money { position: relative; }
        .ef-peso { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 600; color: #1f2d3d; pointer-events: none; z-index: 1; }
        .ef-money .tt-input { padding-left: 2.2rem; }

        .ef-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; }
        .ef-note { color: #5b6b7f; font-style: italic; }
        .ef-buttons { display: flex; gap: .75rem; }
        .ef-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .ef-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .ef-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ef-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .ef-grid { grid-template-columns: 1fr; }
            .ef-span2 { grid-column: auto; }
            .ef-actions { flex-direction: column; align-items: flex-start; gap: 1rem; }
        }
    </style>
@endsection