@extends('layouts.app')

@section('title', 'New Payment')

@section('content')
    <x-page-banner title="New Payment" subtitle="Record and confirm a passenger payment." />

    <div class="np-crumbs">
        <div>
            <a href="{{ route('tickets.payments') }}">Payments</a>
            <span>/</span>
            <strong>New Payment</strong>
        </div>
        <a href="{{ route('tickets.payments') }}" class="np-back">
            <i class="bi bi-arrow-left"></i> Back to Payments
        </a>
    </div>

    @if ($errors->any())
        <div class="np-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.payments.store') }}" method="POST">
        @csrf

        <x-card title="Payment Information" icon="bi-credit-card">
            <div class="np-fields">

                <div class="tt-field">
                    <label for="payment_id">Payment ID</label>
                    <input type="text" id="payment_id" class="tt-input" value="{{ $nextId }}" readonly>
                </div>

                <div class="tt-field">
                    <label for="ticket">Ticket Number</label>
                    <select id="ticket" name="ticket" class="tt-select" required>
                        <option value="">Select ticket number</option>
                        @foreach ($tickets as $t)
                            <option value="{{ $t['ticket'] }}"
                                    data-passenger="{{ $t['passenger'] }}"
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
                           placeholder="Automatically filled from ticket" value="{{ old('passenger') }}" readonly>
                </div>

                <div class="tt-field">
                    <label for="date">Payment Date</label>
                    <input type="date" id="date" name="date" class="tt-input"
                           value="{{ old('date', date('Y-m-d')) }}" required>
                </div>

                <div class="tt-field">
                    <label for="method">Payment Method</label>
                    <select id="method" name="method" class="tt-select" required>
                        @foreach ($methods as $method)
                            <option value="{{ $method }}" @selected(old('method', 'Cash') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="amount">Amount</label>
                    <div class="np-money">
                        <span>₱</span>
                        <input type="number" id="amount" name="amount" class="tt-input"
                               step="0.01" min="0" placeholder="0.00" value="{{ old('amount') }}" required>
                    </div>
                </div>

                <div class="tt-field">
                    <label for="reference">Reference Number <small>(Optional)</small></label>
                    <input type="text" id="reference" name="reference" class="tt-input"
                           placeholder="Enter reference number" value="{{ old('reference') }}">
                </div>

                <div class="tt-field">
                    <label for="status">Payment Status</label>
                    <select id="status" name="status" class="tt-select">
                        @foreach (['Pending', 'Completed'] as $s)
                            <option value="{{ $s }}" @selected(old('status', 'Pending') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field np-full">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" class="tt-input" rows="3"
                              placeholder="Enter additional payment details (optional)">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="np-footer">
                <div class="np-info">
                    <i class="bi bi-info-circle-fill"></i>
                    Please verify the ticket details and amount before saving.
                </div>

                <a href="{{ route('tickets.payments') }}" class="tt-btn np-cancel">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-check-lg"></i> Save Payment
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .np-crumbs { display: flex; justify-content: space-between; align-items: center; margin: 1rem .25rem; font-size: .95rem; }
        .np-crumbs a { color: #0a5bd3; text-decoration: none; font-weight: 600; }
        .np-crumbs span { margin: 0 .4rem; color: #64748b; }
        .np-crumbs strong { color: #0a3d8f; }
        .np-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.5rem; }
        .np-full { grid-column: 1 / -1; }
        .np-fields small { font-weight: 500; }
        .np-money { display: flex; }
        .np-money span { display: flex; align-items: center; padding: 0 .9rem; background: #e8f0fb; border: 1px solid #d3e0f2; border-right: 0; border-radius: 8px 0 0 8px; color: #0a3d8f; font-weight: 700; }
        .np-money .tt-input { border-radius: 0 8px 8px 0; flex: 1; }
        input[readonly].tt-input { background: #e9eef5; }
        .np-footer { display: flex; align-items: center; gap: .75rem; margin-top: 1.25rem; }
        .np-info { flex: 1; display: flex; align-items: center; gap: .6rem; padding: .8rem 1rem; background: #dfeafb; border-radius: 8px; color: #0a3d8f; font-weight: 500; }
        .np-info i { font-size: 1.2rem; color: #0a5bd3; }
        .np-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .np-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .np-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .np-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .np-fields { grid-template-columns: 1fr; }
            .np-footer { flex-wrap: wrap; }
            .np-info { flex-basis: 100%; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ticket    = document.getElementById('ticket');
            const passenger = document.getElementById('passenger');
            const amount    = document.getElementById('amount');

            function fillPassenger() {
                const selected = ticket.options[ticket.selectedIndex];
                passenger.value = selected.dataset.passenger || '';
            }

            ticket.addEventListener('change', function () {
                const selected = ticket.options[ticket.selectedIndex];
                fillPassenger();
                amount.value = selected.dataset.fare ? Number(selected.dataset.fare).toFixed(2) : '';
            });

            fillPassenger();
        });
    </script>
@endsection