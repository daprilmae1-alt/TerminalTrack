@extends('layouts.app')

@section('title', 'Process Refund')

@section('content')
    <x-page-banner title="Process Refund" subtitle="Cancel a ticket and process its refund." />

    @if ($errors->any())
        <div class="pr-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.refunds.store') }}" method="POST">
        @csrf

        <div class="pr-grid">

            {{-- TICKET DETAILS --}}
            <div class="pr-cell">
                <x-card title="Ticket Details" icon="bi-ticket-perforated">
                    <div class="pr-fields">
                        <div class="tt-field pr-full">
                            <label for="ticket">Ticket No. <span class="pr-req">*</span></label>
                            <select id="ticket" name="ticket" class="tt-select" required>
                                <option value="">Select Ticket</option>
                                @foreach ($tickets as $t)
                                    <option value="{{ $t['ticket'] }}"
                                            data-passenger="{{ $t['passenger'] }}"
                                            data-route="{{ $t['route'] }}"
                                            data-fare="{{ $t['fare'] }}"
                                            @selected(old('ticket') === $t['ticket'])>
                                        {{ $t['ticket'] }} - {{ $t['passenger'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="passenger">Passenger Name</label>
                            <input type="text" id="passenger" name="passenger" class="tt-input"
                                   value="{{ old('passenger') }}" readonly>
                        </div>

                        <div class="tt-field">
                            <label for="route">Route</label>
                            <input type="text" id="route" name="route" class="tt-input"
                                   value="{{ old('route') }}" readonly>
                        </div>

                        <div class="tt-field pr-full">
                            <label for="fare">Original Fare</label>
                            <input type="text" id="fare" class="tt-input" value="₱0.00" readonly>
                        </div>
                    </div>
                </x-card>
            </div>

            {{-- REFUND DETAILS --}}
            <div class="pr-cell">
                <x-card title="Refund Details" icon="bi-cash-coin">
                    <div class="pr-fields">
                        <div class="tt-field">
                            <label for="date">Cancellation Date <span class="pr-req">*</span></label>
                            <input type="date" id="date" name="date" class="tt-input"
                                   value="{{ old('date', date('Y-m-d')) }}" required>
                        </div>

                        <div class="tt-field">
                            <label for="refund_percent">Refund Percentage</label>
                            <select id="refund_percent" name="refund_percent" class="tt-select">
                                @foreach ([100 => 'Full refund (100%)', 80 => '80%', 50 => '50%', 0 => 'No refund (0%)'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('refund_percent', 100) == $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="amount">Refund Amount</label>
                            <input type="text" id="amount" name="amount" class="tt-input"
                                   value="{{ old('amount', '0.00') }}" readonly>
                        </div>

                        <div class="tt-field">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="tt-select">
                                @foreach (['Pending', 'Refunded'] as $s)
                                    <option value="{{ $s }}" @selected(old('status', 'Pending') === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field pr-full">
                            <label for="reason">Reason for Cancellation <span class="pr-req">*</span></label>
                            <textarea id="reason" name="reason" class="tt-input" rows="3"
                                      placeholder="Enter reason..." required>{{ old('reason') }}</textarea>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        <div class="pr-actions">
            <a href="{{ route('tickets.refunds') }}" class="tt-btn pr-cancel">
                <i class="bi bi-arrow-left"></i> Cancel
            </a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-check-lg"></i> Process Refund
            </button>
        </div>
    </form>

    <style>
        .pr-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
        .pr-cell > * { height: 100%; }
        .pr-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
        .pr-full { grid-column: 1 / -1; }
        .pr-req { color: #dc2626; }
        .pr-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #e3ecf7; }
        .pr-cancel { background: #cbd5e1; color: #1e293b; text-decoration: none; }
        .pr-cancel:hover { background: #b6c2d3; color: #1e293b; }
        .pr-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .pr-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        input[readonly].tt-input { background: #f1f5f9; }
        @media (max-width: 900px) {
            .pr-grid, .pr-fields { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ticket   = document.getElementById('ticket');
            const passenger = document.getElementById('passenger');
            const route    = document.getElementById('route');
            const fareBox  = document.getElementById('fare');
            const percent  = document.getElementById('refund_percent');
            const amount   = document.getElementById('amount');

            function update() {
                const selected = ticket.options[ticket.selectedIndex];
                const fare = Number(selected.dataset.fare || 0);
                const refund = fare * Number(percent.value || 0) / 100;

                passenger.value = selected.dataset.passenger || '';
                route.value = selected.dataset.route || '';
                fareBox.value = '₱' + fare.toFixed(2);
                amount.value = refund.toFixed(2);
            }

            ticket.addEventListener('change', update);
            percent.addEventListener('change', update);
            update();
        });
    </script>
@endsection