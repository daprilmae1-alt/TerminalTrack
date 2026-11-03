@extends('layouts.app')

@section('title', 'Edit Terminal')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ee-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.stops') }}">Stops / Terminals</a>
        <span>/</span>
        <strong>Edit Terminal</strong>
    </nav>

    <x-page-banner title="Edit Terminal" subtitle="Update terminal information." />

    @if ($errors->any())
        <div class="ee-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('routes.stops.update', $terminal['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Terminal Information" icon="bi-geo-alt">
            <div class="ee-grid">

                <div class="tt-field">
                    <label for="name">Terminal Name <span class="ee-req">*</span></label>
                    <input type="text" id="name" name="name" class="tt-input"
                           value="{{ old('name', $terminal['name']) }}">
                </div>

                <div class="tt-field">
                    <label for="location">Location <span class="ee-req">*</span></label>
                    <select id="location" name="location" class="tt-select">
                        <option value="">Select location</option>
                        @foreach ($locations as $l)
                            <option value="{{ $l }}" @selected(old('location', $terminal['location']) === $l)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="capacity">Capacity <span class="ee-req">*</span></label>
                    <div class="ee-unit-wrap">
                        <input type="number" min="1" id="capacity" name="capacity" class="tt-input"
                               value="{{ old('capacity', $terminal['capacity']) }}">
                        <span class="ee-unit">buses</span>
                    </div>
                </div>

                <div class="tt-field">
                    <label for="status">Status <span class="ee-req">*</span></label>
                    <select id="status" name="status" class="tt-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $terminal['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field ee-span2">
                    <label for="address">Address <span class="ee-req">*</span></label>
                    <input type="text" id="address" name="address" class="tt-input"
                           value="{{ old('address', $terminal['address']) }}">
                </div>

                <div class="tt-field ee-span2">
                    <label for="contact">Contact Number <span class="ee-req">*</span></label>
                    <input type="text" id="contact" name="contact" class="tt-input"
                           value="{{ old('contact', $terminal['contact']) }}">
                </div>

                <div class="tt-field ee-span2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" class="tt-input"
                              placeholder="Enter description (optional)">{{ old('description', $terminal['description']) }}</textarea>
                </div>
            </div>

            <div class="ee-actions">
                <small class="ee-note">Fields marked <span class="ee-req">*</span> are required.</small>
                <div class="ee-buttons">
                    <a href="{{ route('routes.stops') }}" class="tt-btn ee-cancel">Cancel</a>
                    <button type="submit" class="tt-btn tt-btn--primary">
                        <i class="bi bi-floppy"></i> Save Changes
                    </button>
                </div>
            </div>
        </x-card>
    </form>

    <style>
        .ee-crumbs { display: flex; gap: .5rem; align-items: center; margin: 0 0 1rem; font-size: 1.05rem; }
        .ee-crumbs a { color: #0a5bd3; text-decoration: none; }
        .ee-crumbs span { color: #8a97a8; }
        .ee-crumbs strong { color: #1f2d3d; font-weight: 500; }

        .ee-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .ee-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }
        .ee-req { color: #d92d20; }

        .ee-unit-wrap { display: flex; align-items: stretch; }
        .ee-unit-wrap .tt-input { flex: 1; border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .ee-unit { display: flex; align-items: center; padding: 0 1rem; background: #eef2f7; color: #5b6b7f; border: 1px solid #d3e0f2; border-left: 0; border-radius: 0 8px 8px 0; }

        .ee-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; }
        .ee-note { color: #5b6b7f; font-style: italic; }
        .ee-buttons { display: flex; gap: .75rem; }
        .ee-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .ee-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .ee-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ee-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .ee-grid { grid-template-columns: 1fr; }
            .ee-span2 { grid-column: auto; }
            .ee-actions { flex-direction: column; align-items: flex-start; gap: 1rem; }
        }
    </style>
@endsection