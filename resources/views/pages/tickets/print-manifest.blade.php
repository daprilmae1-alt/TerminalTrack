@extends('layouts.app')

@section('title', 'Print Manifest')

@section('content')
    <div class="no-print">
        <x-page-banner title="Print Manifest" subtitle="View and print the boarding manifest for this trip." />

        <div class="pm-toolbar">
            <button type="button" class="tt-btn tt-btn--primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Print
            </button>
            <button type="button" class="tt-btn pm-outline" onclick="window.print()"
                    title="In the print window, choose Save as PDF">
                <i class="bi bi-download"></i> Export PDF
            </button>
        </div>
    </div>

    <div class="pm-sheet">

        {{-- TRIP HEADER --}}
        <div class="pm-trip">
            <div class="pm-trip__icon"><i class="bi bi-bus-front-fill"></i></div>

            <div class="pm-trip__title">
                <h2>Trip Manifest</h2>
                <p>{{ $trip['ticket'] }} &nbsp;|&nbsp; {{ $trip['route'] }}</p>
            </div>

            <div class="pm-trip__meta">
                <i class="bi bi-calendar3"></i>
                <div><span>Departure Date</span><strong>{{ $trip['date'] }}</strong></div>
            </div>

            <div class="pm-trip__meta">
                <i class="bi bi-clock"></i>
                <div><span>Departure Time</span><strong>{{ $trip['time'] }}</strong></div>
            </div>

            <div class="pm-trip__meta">
                <i class="bi bi-bus-front"></i>
                <div><span>Bus No.</span><strong>{{ $trip['bus'] }}</strong></div>
            </div>
        </div>

        {{-- PASSENGER LIST --}}
        <div class="pm-list">
            <div class="pm-list__head">Passenger List</div>

            <div class="tt-table-wrap">
                <table class="tt-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ticket No.</th>
                            <th>Passenger Name</th>
                            <th>Route</th>
                            <th>Seat No.</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($manifest as $m)
                            <tr>
                                <td class="tt-num">{{ $loop->iteration }}</td>
                                <td>{{ $m['ticket'] }}</td>
                                <td>{{ $m['passenger'] }}</td>
                                <td>{{ $m['route'] }}</td>
                                <td>{{ $m['seat'] }}</td>
                                <td><x-status-badge :status="$m['status']" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="tt-empty">No passengers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="pm-footer">
            <div class="pm-generated">
                Generated on: {{ $generated->format('F d, Y') }} &nbsp;|&nbsp; {{ $generated->format('h:i A') }}
            </div>
            <div class="pm-signature">
                <div class="pm-signature__line"></div>
                <span>Authorized Signature</span>
            </div>
        </div>
    </div>

    <div class="no-print">
        <a href="{{ route('tickets.manifest') }}" class="tt-btn pm-outline pm-back">
            <i class="bi bi-chevron-left"></i> Back to Manifest
        </a>
    </div>

    <style>
        .pm-toolbar { display: flex; justify-content: flex-end; gap: .75rem; margin: 1.25rem 0 1rem; }
        .pm-outline { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .pm-outline:hover { background: #eef4fd; color: #0a5bd3; }
        .pm-back { margin-top: 1.25rem; }

        .pm-sheet { background: #fff; border: 1px solid #e3ecf7; border-radius: 14px; padding: 1.5rem; }

        .pm-trip { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; padding-bottom: 1.25rem; }
        .pm-trip__icon { width: 84px; height: 84px; border-radius: 50%; background: #cfe2fa; display: flex; align-items: center; justify-content: center; color: #0a3d8f; font-size: 2.4rem; flex-shrink: 0; }
        .pm-trip__title { flex: 1 1 220px; }
        .pm-trip__title h2 { margin: 0; color: #0a3d8f; font-size: 1.7rem; font-weight: 700; }
        .pm-trip__title p { margin: .25rem 0 0; font-size: 1.1rem; font-weight: 700; color: #0f2a52; }
        .pm-trip__meta { display: flex; align-items: center; gap: .75rem; padding-left: 1.5rem; border-left: 1px solid #dbe6f5; }
        .pm-trip__meta > i { font-size: 1.6rem; color: #0a5bd3; }
        .pm-trip__meta span { display: block; font-size: .85rem; color: #64748b; }
        .pm-trip__meta strong { font-size: 1.1rem; color: #0f2a52; }

        .pm-list { border: 1px solid #dbe6f5; border-radius: 10px; overflow: hidden; }
        .pm-list__head { padding: .8rem 1rem; background: #dfeafb; color: #0a3d8f; font-size: 1.2rem; font-weight: 700; }

        .pm-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #dbe6f5; }
        .pm-generated { color: #0a3d8f; font-size: .95rem; }
        .pm-signature { width: 220px; text-align: center; font-size: .85rem; color: #0f2a52; }
        .pm-signature__line { border-top: 1.5px solid #0a3d8f; margin-bottom: .3rem; }

        @media (max-width: 900px) {
            .pm-trip__meta { padding-left: 0; border-left: 0; }
        }

        @media print {
            .no-print,
            .tt-sidebar,
            .tt-topbar,
            header,
            aside { display: none !important; }

            body, main, .tt-main, .tt-content, .tt-page { margin: 0 !important; padding: 0 !important; background: #fff !important; }
            .pm-sheet { border: 0; padding: 0; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
@endsection