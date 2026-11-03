@extends('layouts.app')

@section('title', 'Edit Route')

@section('content')
    <x-page-banner title="Edit Route" subtitle="Update route details and information." />

    {{-- BREADCRUMB --}}
    <nav class="er-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.index') }}">Route Management</a>
        <span>/</span>
        <strong>Edit Route</strong>
    </nav>

    @if ($errors->any())
        <div class="er-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('routes.update', $routeData['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Route Information" icon="bi-sign-turn-right">
            <div class="er-grid">

                {{-- Route Name --}}
                <div class="tt-field">
                    <label for="name">Route Name</label>
                    <input type="text" id="name" name="name" class="tt-input"
                           value="{{ old('name', $routeData['name']) }}">
                </div>

                {{-- Origin --}}
                <div class="tt-field">
                    <label for="origin">Origin</label>
                    <div class="er-input">
                        <i class="bi bi-geo-alt-fill"></i>
                        <select id="origin" name="origin" class="tt-select">
                            <option value="">Select origin</option>
                            @foreach ($locations as $l)
                                <option value="{{ $l }}" @selected(old('origin', $routeData['origin']) === $l)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Destination --}}
                <div class="tt-field">
                    <label for="destination">Destination</label>
                    <div class="er-input">
                        <i class="bi bi-geo-alt-fill"></i>
                        <select id="destination" name="destination" class="tt-select">
                            <option value="">Select destination</option>
                            @foreach ($locations as $l)
                                <option value="{{ $l }}" @selected(old('destination', $routeData['destination']) === $l)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Distance --}}
                <div class="tt-field">
                    <label for="distance">Distance (km)</label>
                    <div class="er-distance">
                        <div class="er-input er-distance__field">
                            <i class="bi bi-signpost-2-fill"></i>
                            <input type="number" min="1" step="any" id="distance" name="distance" class="tt-input"
                                   value="{{ old('distance', $routeData['distance']) }}">
                        </div>
                        <span class="er-unit">km</span>
                    </div>
                </div>

                {{-- Status --}}
                <div class="tt-field">
                    <label for="status">Status</label>
                    <div class="er-input">
                        <i class="bi bi-circle-fill er-dot" id="erDot"></i>
                        <select id="status" name="status" class="tt-select er-status">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected(old('status', $routeData['status']) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Remarks --}}
                <div class="tt-field">
                    <label for="remarks">Remarks (Optional)</label>
                    <div class="er-input er-input--area">
                        <i class="bi bi-chat-square-text"></i>
                        <textarea id="remarks" name="remarks" rows="3" class="tt-input"
                                  placeholder="Enter additional details (optional)">{{ old('remarks', $routeData['remarks']) }}</textarea>
                    </div>
                </div>
            </div>
        </x-card>

        <div class="er-actions">
            <a href="{{ route('routes.index') }}" class="tt-btn er-cancel">Cancel</a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-floppy"></i> Save Changes
            </button>
        </div>
    </form>

    <style>
        .er-crumbs { display: flex; gap: .5rem; align-items: center; margin: 1rem 0; font-size: 1.05rem; }
        .er-crumbs a { color: #0a5bd3; text-decoration: none; }
        .er-crumbs span { color: #8a97a8; }
        .er-crumbs strong { color: #0a3d8f; }

        .er-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }

        .er-input { position: relative; }
        .er-input > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #0a5bd3; font-size: 1.15rem; pointer-events: none; z-index: 1; }
        .er-input .tt-input, .er-input .tt-select { width: 100%; padding-left: 2.8rem; }
        .er-input--area > i { top: 18px; transform: none; }

        .er-distance { display: flex; align-items: stretch; }
        .er-distance__field { flex: 1; }
        .er-distance__field .tt-input { border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .er-unit { display: flex; align-items: center; padding: 0 1rem; background: #eef2f7; color: #5b6b7f; border: 1px solid #d3e0f2; border-left: 0; border-radius: 0 8px 8px 0; }

        .er-status.is-active   { background: #e3f6ea; border-color: #8fd5a8; color: #1a7f4b; font-weight: 600; }
        .er-status.is-inactive { background: #fdecec; border-color: #f0b4b4; color: #b42318; font-weight: 600; }
        .er-dot { color: #1a7f4b !important; }
        .er-dot.is-inactive { color: #b42318 !important; }

        .er-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .er-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .er-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .er-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .er-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .er-grid { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        (function () {
            const status = document.getElementById('status');
            const dot    = document.getElementById('erDot');

            // Green for Active, red for Inactive
            function paint() {
                const active = status.value === 'Active';
                status.classList.toggle('is-active', active);
                status.classList.toggle('is-inactive', !active);
                dot.classList.toggle('is-inactive', !active);
            }

            status.addEventListener('change', paint);
            paint();
        })();
    </script>
@endsection