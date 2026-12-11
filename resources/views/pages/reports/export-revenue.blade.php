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