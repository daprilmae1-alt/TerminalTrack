@extends('layouts.app')

@section('title', 'Export Revenue Report')

@section('content')
    <x-page-banner title="Export Revenue Report" subtitle="Choose your export format and report details." />

    <nav class="rv-crumbs">
        <a href="#">Reports</a> <span>/</span> <a href="#">Revenue</a> <span>/</span> <strong>Export</strong>
    </nav>

    @if ($errors->any())
        <div class="rv-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.revenue.download') }}" method="POST">
        @csrf

        {{-- EXPORT SETTINGS --}}
        <x-card title="Export Settings" icon="bi-gear">
            <div class="rv-grid">

                <div class="tt-field">
                    <label for="report_type">Report Type</label>
                    <select id="report_type" name="report_type" class="tt-select">
                        @foreach ($reportTypes as $type)
                            <option value="{{ $type }}" @selected(old('report_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label>Date Range</label>
                    <div class="rv-range">
                        <div>
                            <small>From</small>
                            <input type="date" id="start_date" name="start_date" class="tt-input"
                                   value="{{ old('start_date', '2025-06-01') }}">
                        </div>
                        <div>
                            <small>To</small>
                            <input type="date" id="end_date" name="end_date" class="tt-input"
                                   value="{{ old('end_date', '2025-06-30') }}">
                        </div>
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
                    <label for="method">Payment Method</label>
                    <select id="method" name="method" class="tt-select">
                        <option value="">All Methods</option>
                        @foreach ($methods as $m)
                            <option value="{{ $m }}" @selected(old('method') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h4 class="rv-sub">Export Format</h4>
            <div class="rv-formats">
                <label class="rv-format">
                    <input type="radio" name="format" value="pdf" {{ old('format', 'pdf') === 'pdf' ? 'checked' : '' }}>
                    <span class="rv-radio"></span>
                    <i class="bi bi-file-earmark-pdf-fill" style="color:#e03a2f"></i>
                    <strong>PDF</strong>
                    <small>Best for printing and sharing</small>
                </label>
                <label class="rv-format">
                    <input type="radio" name="format" value="excel" {{ old('format') === 'excel' ? 'checked' : '' }}>
                    <span class="rv-radio"></span>
                    <i class="bi bi-file-earmark-excel-fill" style="color:#1d8348"></i>
                    <strong>Excel</strong>
                    <small>Best for data analysis</small>
                </label>
                <label class="rv-format">
                    <input type="radio" name="format" value="csv" {{ old('format') === 'csv' ? 'checked' : '' }}>
                    <span class="rv-radio"></span>
                    <i class="bi bi-table" style="color:#6c47d6"></i>
                    <strong>CSV</strong>
                    <small>Plain data file</small>
                </label>
            </div>
        </x-card>

        <div class="rv-gap"></div>

        {{-- REPORT PREVIEW --}}
        <x-card title="Report Preview" icon="bi-bar-chart-fill">
            <div class="rv-stats">
                <div class="rv-stat">
                    <div class="rv-icon rv-icon--solid">₱</div>
                    <div><small>Total Revenue</small><strong id="rvTotal">₱0.00</strong></div>
                </div>
                <div class="rv-stat">
                    <div class="rv-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
                    <div><small>Total Tickets</small><strong id="rvTickets">0</strong></div>
                </div>
                <div class="rv-stat">
                    <div class="rv-icon"><i class="bi bi-credit-card-fill"></i></div>
                    <div><small>Payment Methods</small><strong id="rvMethods">0</strong></div>
                </div>
            </div>

            <div class="rv-table-wrap">
                <table class="rv-table">
                    <thead>
                        <tr>
                            <th>Ticket No.</th>
                            <th>Route</th>
                            <th>Passenger Name</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="rvBody"></tbody>
                </table>
            </div>
        </x-card>

        <div class="rv-actions">
            <a href="{{ route('reports.revenue.export') }}" class="tt-btn rv-cancel">Cancel</a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-download"></i> Export Report
            </button>
        </div>
    </form>

    <style>
        .rv-crumbs { margin: .2rem 0 1rem; color: #0a5bd3; }
        .rv-crumbs a { color: #0a5bd3; text-decoration: none; }
        .rv-crumbs span { margin: 0 .4rem; color: #1f2d3d; }
        .rv-crumbs strong { color: #1f2d3d; }

        .rv-grid { display: grid; grid-template-columns: 1.2fr 1.6fr 1fr 1fr; gap: 1rem 1.5rem; }
        .rv-range { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
        .rv-range small { display: block; font-size: .75rem; color: #5b6b7f; margin-bottom: .15rem; }
        .rv-sub { margin: 1.25rem 0 .6rem; color: #0a3d8f; font-weight: 700; font-size: 1.1rem; }
        .rv-gap { height: 1.25rem; }

        .rv-formats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .rv-format { position: relative; display: flex; flex-direction: column; align-items: center; gap: .15rem; padding: 1rem; border: 1.5px solid #d3e0f2; border-radius: 10px; background: #fff; cursor: pointer; text-align: center; }
        .rv-format i { font-size: 2.2rem; }
        .rv-format strong { color: #0a3d8f; font-size: 1.1rem; }
        .rv-format small { color: #5b6b7f; }
        .rv-format input { position: absolute; opacity: 0; }
        .rv-radio { position: absolute; top: .7rem; right: .8rem; width: 20px; height: 20px; border: 1.5px solid #9db9e3; border-radius: 50%; background: #fff; }
        .rv-format:has(input:checked) { border-color: #0a5bd3; box-shadow: 0 0 0 1px #0a5bd3; }
        .rv-format:has(input:checked) .rv-radio { border: 6px solid #0a5bd3; }

        .rv-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem; }
        .rv-stat { display: flex; align-items: center; gap: .9rem; padding: .8rem 1rem; border: 1px solid #d3e0f2; border-radius: 8px; }
        .rv-stat small { display: block; color: #0a3d8f; font-weight: 500; }
        .rv-stat strong { font-size: 1.6rem; color: #0a2a5e; line-height: 1.2; }
        .rv-icon { width: 48px; height: 48px; border-radius: 50%; background: #e0ecfb; color: #0a5bd3; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .rv-icon--solid { background: #0a5bd3; color: #fff; font-weight: 700; }

        .rv-table-wrap { max-height: 150px; overflow-y: auto; border: 1px solid #d3e0f2; border-radius: 8px; }
        .rv-table { width: 100%; border-collapse: collapse; }
        .rv-table th { position: sticky; top: 0; background: #e8f0fb; color: #0a3d8f; padding: .6rem .9rem; text-align: left; font-weight: 700; }
        .rv-table td { padding: .5rem .9rem; border-top: 1px solid #e3ebf7; }
        .rv-empty { text-align: center !important; color: #8a97a8; padding: 1.2rem !important; }

        .rv-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .rv-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .rv-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .rv-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .rv-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 1000px) {
            .rv-grid, .rv-formats, .rv-stats { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        (function () {
            const data = @json($data);

            const start  = document.getElementById('start_date');
            const end    = document.getElementById('end_date');
            const route  = document.getElementById('route');
            const method = document.getElementById('method');
            const body   = document.getElementById('rvBody');

            const peso = n => '₱' + Number(n).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            function esc(s) {
                const d = document.createElement('div');
                d.textContent = s;
                return d.innerHTML;
            }

            function render() {
                const rows = data.filter(r =>
                    (!start.value  || r.date >= start.value) &&
                    (!end.value    || r.date <= end.value) &&
                    (!route.value  || r.route === route.value) &&
                    (!method.value || r.method === method.value)
                );

                const total = rows.reduce((sum, r) => sum + Number(r.amount), 0);

                document.getElementById('rvTotal').textContent   = peso(total);
                document.getElementById('rvTickets').textContent = rows.length;
                document.getElementById('rvMethods').textContent = new Set(rows.map(r => r.method)).size;

                if (!rows.length) {
                    body.innerHTML = '<tr><td colspan="6" class="rv-empty">No records match your filters.</td></tr>';
                    return;
                }

                body.innerHTML = rows.map(r => `
                    <tr>
                        <td>${esc(r.ticket_no)}</td>
                        <td>${esc(r.route)}</td>
                        <td>${esc(r.passenger)}</td>
                        <td>${peso(r.amount)}</td>
                        <td>${esc(r.method)}</td>
                        <td>${esc(r.date)}</td>
                    </tr>`).join('');
            }

            [start, end, route, method].forEach(el => el.addEventListener('change', render));
            render();
        })();
    </script>
@endsection