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
@endsection