@extends('layouts.app')

@section('title', 'Export Trip Logs')

@section('content')
    <x-page-banner title="Export Trip Logs" subtitle="Choose your export format and configure the trip log report." />

    @if ($errors->any())
        <div class="te-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.trip-logs.download') }}" method="POST" id="exportForm">
        @csrf

        {{-- EXPORT SETTINGS --}}
        <x-card title="Export Settings" icon="bi-gear">
            <div class="te-grid">

                <div class="tt-field">
                    <label>Date Range</label>
                    <div class="te-range">
                        <input type="date" id="start_date" name="start_date" class="tt-input" value="{{ old('start_date') }}">
                        <span>-</span>
                        <input type="date" id="end_date" name="end_date" class="tt-input" value="{{ old('end_date') }}">
                    </div>
                </div>

                <div class="tt-field">
                    <label for="route">Route</label>
                    <select id="route" name="route" class="tt-select">
                        <option value="">All Routes</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r }}" @selected(old('route') === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="status">Trip Status</label>
                    <select id="status" name="status" class="tt-select">
                        <option value="">All Status</option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label>File Format</label>
                    <div class="te-options">
                        <label class="te-check"><input type="radio" name="format" value="csv" {{ old('format', 'csv') === 'csv' ? 'checked' : '' }}> CSV</label>
                        <label class="te-check"><input type="radio" name="format" value="excel" {{ old('format') === 'excel' ? 'checked' : '' }}> Excel (.xlsx)</label>
                        <label class="te-check"><input type="radio" name="format" value="pdf" {{ old('format') === 'pdf' ? 'checked' : '' }}> PDF</label>
                    </div>
                </div>

                <div class="tt-field te-span2">
                    <label>Include Columns</label>
                    <div class="te-options">
                        @foreach ($columns as $key => $label)
                            <label class="te-check">
                                <input type="checkbox" name="columns[]" value="{{ $key }}"
                                       {{ in_array($key, old('columns', array_keys($columns))) ? 'checked' : '' }}>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-card>

        <div class="te-gap"></div>

        {{-- EXPORT PREVIEW --}}
        <x-card title="Export Preview" icon="bi-bar-chart">
            <div class="te-info">
                <i class="bi bi-info-circle-fill"></i>
                <span id="teCount">0 trip records match your filters</span>
            </div>

            <div class="te-table-wrap">
                <table class="te-table">
                    <thead>
                        <tr>
                            <th>Trip No.</th>
                            <th>Route</th>
                            <th>Plate No.</th>
                            <th>Driver</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="teBody"></tbody>
                </table>
            </div>
        </x-card>

        <div class="te-actions">
            <a href="{{ route('reports.trip-logs.export') }}" class="tt-btn te-cancel">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-download"></i> Export File
            </button>
        </div>
    </form>

    <style>
        .te-grid { display: grid; grid-template-columns: 1.3fr 1.3fr 1fr; gap: 1.1rem 1.5rem; }
        .te-span2 { grid-column: span 2; }
        .te-gap { height: 1.25rem; }
        .te-range { display: flex; align-items: center; gap: .5rem; }
        .te-range .tt-input { flex: 1; }
        .te-options { display: flex; flex-wrap: wrap; gap: .6rem 1.4rem; padding-top: .55rem; }
        .te-check { display: inline-flex; align-items: center; gap: .45rem; font-weight: 500; cursor: pointer; }
        .te-check input { width: 18px; height: 18px; accent-color: #0a5bd3; }

        .te-info { display: flex; align-items: center; gap: .6rem; margin-bottom: .9rem; color: #0a3d8f; font-weight: 600; }
        .te-info i { color: #0a5bd3; font-size: 1.15rem; }
        .te-table-wrap { overflow-x: auto; border: 1px solid #d3e0f2; border-radius: 8px; }
        .te-table { width: 100%; border-collapse: collapse; text-align: center; }
        .te-table th { background: #e8f0fb; color: #0a3d8f; padding: .65rem; font-weight: 700; }
        .te-table td { padding: .65rem; border-top: 1px solid #e3ebf7; }
        .te-empty { color: #8a97a8; padding: 1.2rem !important; }

        .te-badge { display: inline-block; padding: .2rem .9rem; border-radius: 6px; font-size: .85rem; font-weight: 600; }
        .te-badge--completed { background: #d7f5e3; color: #1a7f4b; }
        .te-badge--pending   { background: #fdebc8; color: #a05a00; }
        .te-badge--ongoing   { background: #d9e8ff; color: #0a5bd3; }
        .te-badge--cancelled { background: #fddede; color: #b42318; }

        .te-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .te-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .te-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .te-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .te-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .te-grid { grid-template-columns: 1fr; }
            .te-span2 { grid-column: auto; }
        }
    </style>

    <script>
        (function () {
            const trips = @json($trips);

            const start  = document.getElementById('start_date');
            const end    = document.getElementById('end_date');
            const route  = document.getElementById('route');
            const status = document.getElementById('status');
            const body   = document.getElementById('teBody');
            const count  = document.getElementById('teCount');

            function esc(s) {
                const d = document.createElement('div');
                d.textContent = s;
                return d.innerHTML;
            }

            function render() {
                const rows = trips.filter(t =>
                    (!start.value  || t.date >= start.value) &&
                    (!end.value    || t.date <= end.value) &&
                    (!route.value  || t.route === route.value) &&
                    (!status.value || t.status === status.value)
                );

                count.textContent = rows.length + ' trip record' + (rows.length === 1 ? '' : 's') + ' match your filters';

                if (!rows.length) {
                    body.innerHTML = '<tr><td colspan="5" class="te-empty">No trips match your filters.</td></tr>';
                    return;
                }

                body.innerHTML = rows.map(t => `
                    <tr>
                        <td>${esc(t.trip_no)}</td>
                        <td>${esc(t.route)}</td>
                        <td>${esc(t.plate_no)}</td>
                        <td>${esc(t.driver)}</td>
                        <td><span class="te-badge te-badge--${t.status.toLowerCase()}">${esc(t.status)}</span></td>
                    </tr>`).join('');
            }

            [start, end, route, status].forEach(el => el.addEventListener('change', render));
            render();

            // Require at least one column
            document.getElementById('exportForm').addEventListener('submit', e => {
                if (!document.querySelectorAll('input[name="columns[]"]:checked').length) {
                    e.preventDefault();
                    alert('Please select at least one column to include.');
                }
            });
        })();
    </script>
@endsection