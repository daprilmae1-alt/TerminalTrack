@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ev-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('vehicles.index') }}">Vehicles</a>
        <span>/</span>
        <strong>Edit Vehicle</strong>
    </nav>

    <x-page-banner title="Edit Vehicle" subtitle="Update vehicle information." />

    @if ($errors->any())
        <div class="ev-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehicles.update', $vehicle['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Vehicle Information" icon="bi-bus-front">
            <div class="ev-grid">

                <div class="tt-field">
                    <label for="plate">Plate Number <span class="ev-req">*</span></label>
                    <input type="text" id="plate" name="plate" class="tt-input"
                           value="{{ old('plate', $vehicle['plate']) }}">
                </div>

                <div class="tt-field">
                    <label for="type">Type <span class="ev-req">*</span></label>
                    <select id="type" name="type" class="tt-select">
                        <option value="">Select type</option>
                        @foreach ($types as $t)
                            <option value="{{ $t }}" @selected(old('type', $vehicle['type']) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="model">Model <span class="ev-req">*</span></label>
                    <input type="text" id="model" name="model" class="tt-input"
                           value="{{ old('model', $vehicle['model']) }}">
                </div>

                <div class="tt-field">
                    <label for="capacity">Capacity <span class="ev-req">*</span></label>
                    <input type="number" min="1" max="200" id="capacity" name="capacity" class="tt-input"
                           value="{{ old('capacity', $vehicle['capacity']) }}">
                </div>

                <div class="tt-field">
                    <label for="status">Status <span class="ev-req">*</span></label>
                    <select id="status" name="status" class="tt-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $vehicle['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div></div>

                <div class="tt-field ev-span2">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="tt-input"
                              placeholder="Enter notes (optional)">{{ old('notes', $vehicle['notes']) }}</textarea>
                </div>
            </div>

            <div class="ev-actions">
                <a href="{{ route('vehicles.index') }}" class="tt-btn ev-cancel">
                    <i class="bi bi-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-floppy"></i> Save Changes
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .ev-crumbs { display: flex; gap: .5rem; align-items: center; margin: 0 0 1rem; font-size: 1.05rem; }
        .ev-crumbs a { color: #0a5bd3; text-decoration: none; }
        .ev-crumbs span { color: #8a97a8; }
        .ev-crumbs strong { color: #0a3d8f; }

        .ev-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .ev-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }
        .ev-req { color: #d92d20; }

        .ev-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.5rem; }
        .ev-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; display: inline-flex; align-items: center; gap: .4rem; }
        .ev-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .ev-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ev-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .ev-grid { grid-template-columns: 1fr; }
            .ev-span2 { grid-column: auto; }
        }
    </style>
@endsection