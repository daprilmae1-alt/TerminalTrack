@extends('layouts.user')
@section('title', 'Ticket Receipt')

@section('content')
    <div class="no-print rc-actions">
        <a href="{{ route('user.bookings.index') }}" class="tt-btn tt-btn--ghost"><i class="bi bi-arrow-left"></i> My Bookings</a>
        <button type="button" class="tt-btn tt-btn--primary" onclick="window.print()"><i class="bi bi-printer"></i> Print Receipt</button>
    </div>

    @php
        $trip      = $ticket->trip;
        $isGcash   = $ticket->payment_method === 'GCash';
        $depart    = $trip ? $trip->trip_date->format('M j, Y') . ' · ' . \Carbon\Carbon::parse($trip->departure_time)->format('h:i A') : '—';
        $payStatus = ($ticket->is_paid || strtolower((string) $ticket->payment_status) === 'paid') ? 'paid' : 'unpaid';
    @endphp

    <div class="rc-sheet">
        <div class="rc-top">
            <div>
                <div class="rc-brand">Terminal<span>Track</span></div>
                <div class="rc-sub">Bus Terminal Management System</div>
            </div>
            <div class="rc-title">TICKET RECEIPT</div>
        </div>

        <div class="rc-code">
            <div>
                <div class="rc-label">Booking No.</div>
                <div class="rc-code__no">{{ $ticket->ticket_no }}</div>
            </div>
            <x-status-badge :status="ucfirst($ticket->status)" />
        </div>

        <dl class="rc-grid">
            <div><dt>Passenger</dt><dd>{{ $ticket->passenger_name }}</dd></div>
            <div><dt>Seat No.</dt><dd>{{ $ticket->seat_no ?? '—' }}</dd></div>
            <div><dt>Route</dt><dd>{{ $ticket->route }}</dd></div>
            <div><dt>Departure</dt><dd>{{ $depart }}</dd></div>
            <div><dt>Bus / Plate No.</dt><dd>{{ $trip?->vehicle?->plate_no ?? '—' }}</dd></div>
            <div><dt>Date Issued</dt><dd>{{ $ticket->issued_at?->format('M j, Y h:i A') }}</dd></div>
        </dl>

        <div class="rc-pay">
            <div class="rc-pay__row"><span>Payment Method</span><strong>{{ $ticket->payment_method }}</strong></div>
            <div class="rc-pay__row">
                <span>Payment Status</span>
                <strong style="color: {{ $payStatus === 'paid' ? '#16a34a' : '#d97706' }}">{{ ucfirst($payStatus) }}</strong>
            </div>
            @if ($isGcash)
                @if ($ticket->payer_number)
                    <div class="rc-pay__row"><span>GCash Number</span><strong>{{ $ticket->payer_number }}</strong></div>
                @endif
                <div class="rc-pay__row"><span>GCash Reference No.</span><strong>{{ $ticket->payment_reference ?: 'Screenshot submitted' }}</strong></div>
            @endif
            <div class="rc-pay__row rc-pay__total"><span>Total Fare</span><strong>₱{{ number_format($ticket->amount, 2) }}</strong></div>
        </div>

        @if ($isGcash && $ticket->payment_proof)
            <div class="rc-proof no-print">
                <div class="rc-label">Payment screenshot</div>
                <a href="{{ asset('storage/' . $ticket->payment_proof) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/' . $ticket->payment_proof) }}" alt="Payment screenshot">
                </a>
            </div>
        @endif

        <p class="rc-foot">Please present this receipt (printed or on your phone) at the terminal before boarding. Arrive at least 30 minutes before departure. Thank you for riding with us!</p>
    </div>
@endsection

@push('styles')
<style>
    .rc-actions{display:flex;justify-content:space-between;gap:10px;margin:16px 0}
    .rc-sheet{max-width:720px;margin:0 auto 32px;background:#fff;border:1px solid #d7e3f7;border-radius:14px;padding:28px 32px;font-family:inherit;color:#0b2a5b}
    .rc-top{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px dashed #cfe0ff;padding-bottom:16px;margin-bottom:18px}
    .rc-brand{font-size:26px;font-weight:700}
    .rc-brand span{color:#0a84ff}
    .rc-sub{font-size:12px;color:#5a6f8f}
    .rc-title{font-weight:700;letter-spacing:2px;color:#0a63d1;font-size:14px}
    .rc-label{font-size:12px;color:#5a6f8f}
    .rc-code{display:flex;justify-content:space-between;align-items:center;background:#f3f8ff;border:1px solid #cfe0ff;border-radius:10px;padding:14px 18px;margin-bottom:18px}
    .rc-code__no{font-size:26px;font-weight:700;letter-spacing:1px}
    .rc-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 24px;margin:0 0 20px}
    .rc-grid dt{font-size:12px;color:#5a6f8f;margin:0}
    .rc-grid dd{margin:2px 0 0;font-size:16px;font-weight:600}
    .rc-pay{border-top:1px solid #e3ecfa;padding-top:12px}
    .rc-pay__row{display:flex;justify-content:space-between;padding:6px 0;font-size:14px}
    .rc-pay__row span{color:#5a6f8f}
    .rc-pay__total{border-top:2px dashed #cfe0ff;margin-top:8px;padding-top:12px;font-size:18px}
    .rc-pay__total span{color:#0b2a5b;font-weight:600}
    .rc-proof{margin-top:16px}
    .rc-proof img{max-width:200px;max-height:200px;border:1px solid #d7e3f7;border-radius:8px;margin-top:6px}
    .rc-foot{margin:20px 0 0;font-size:12px;color:#5a6f8f;text-align:center;border-top:1px solid #e3ecfa;padding-top:14px}

    /* ---- Print: small ticket (80 mm wide) on an A4 sheet ---- */
@media print{
    @page{size:A4 portrait;margin:0}      /* margin 0 also hides the browser's date/title header & footer */
    html,body{background:#fff !important}
    .tt-alert{display:none !important}

    .rc-sheet{
        width:80mm;max-width:80mm;           /* <-- ticket width: change this to resize */
        margin:10mm auto 0;padding:5mm;
        border:1px dashed #333;border-radius:0;box-shadow:none;
        font-size:11px;color:#000;
        page-break-inside:avoid;break-inside:avoid;
    }
    .rc-top{flex-direction:column;gap:4px;padding-bottom:8px;margin-bottom:8px}
    .rc-brand{font-size:20px}
    .rc-sub,.rc-label,.rc-grid dt{font-size:9px}
    .rc-title{font-size:11px;letter-spacing:1.5px}
    .rc-code{padding:8px 10px;margin-bottom:8px}
    .rc-code__no{font-size:18px}
    .rc-grid{grid-template-columns:1fr;gap:6px;margin-bottom:8px}
    .rc-grid dd{font-size:12px;margin-top:0}
    .rc-pay__row{font-size:11px;padding:3px 0}
    .rc-pay__total{font-size:14px;margin-top:4px;padding-top:6px}
    .rc-foot{font-size:8px;margin-top:8px;padding-top:6px}
}
</style>
@endpush