@extends('layouts.app')

@section('title', 'New Booking')

@section('content')
    <x-page-banner title="New Booking" subtitle="Create a new ticket for a passenger." />

    @if ($errors->any())
        <div class="nb-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.bookings.store') }}" method="POST">
        @csrf

        <div class="nb-grid">

            {{-- PASSENGER INFORMATION --}}
            <div class="nb-cell">
                <x-card title="Passenger Information" icon="bi-people">
                    <div class="nb-fields">
                        <div class="tt-field">
                            <label for="passenger_name">Passenger Name <span class="nb-req">*</span></label>
                            <input type="text" id="passenger_name" name="passenger_name" class="tt-input"
                                   placeholder="Enter passenger name..." value="{{ old('passenger_name') }}" required>
                        </div>

                        <div class="tt-field">
                            <label for="contact_number">Contact Number <span class="nb-req">*</span></label>
                            <input type="tel" id="contact_number" name="contact_number" class="tt-input"
                                   placeholder="09XX XXX XXXX" value="{{ old('contact_number') }}" required>
                        </div>

                        <div class="tt-field">
                            <label for="email">Email Address (Optional)</label>
                            <input type="email" id="email" name="email" class="tt-input"
                                   placeholder="Enter email address..." value="{{ old('email') }}">
                        </div>

                        <div class="tt-field">
                            <label for="passenger_type">Passenger Type</label>
                            <select id="passenger_type" name="passenger_type" class="tt-select">
                                @foreach (['Regular' => 'Regular Passenger', 'Student' => 'Student', 'Senior Citizen' => 'Senior Citizen', 'PWD' => 'PWD'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('passenger_type', 'Regular') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </x-card>
            </div>

            {{-- TRIP DETAILS --}}
            <div class="nb-cell">
                <x-card title="Trip Details" icon="bi-bus-front">
                    <div class="nb-fields">
                        <div class="tt-field">
                            <label for="route">Route <span class="nb-req">*</span></label>
                            <select id="route" name="route" class="tt-select" required>
                                <option value="">Select Route</option>
                                @foreach ($routes as $key => $value)
                                    @php
                                        $name = is_string($key) ? $key : $value;
                                        $fare = is_string($key) ? $value : 0;
                                    @endphp
                                    <option value="{{ $name }}" data-fare="{{ $fare }}" @selected(old('route') === $name)>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="destination">Destination <span class="nb-req">*</span></label>
                            <select id="destination" name="destination" class="tt-select" required>
                                <option value="">Select Destination</option>
                                @foreach ($destinations as $destination)
                                    <option value="{{ $destination }}" @selected(old('destination') === $destination)>
                                        {{ $destination }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="departure_date">Departure Date <span class="nb-req">*</span></label>
                            <input type="date" id="departure_date" name="departure_date" class="tt-input"
                                   min="{{ date('Y-m-d') }}" value="{{ old('departure_date') }}" required>
                        </div>

                        <div class="tt-field">
                            <label for="departure_time">Departure Time <span class="nb-req">*</span></label>
                            <input type="time" id="departure_time" name="departure_time" class="tt-input"
                                   value="{{ old('departure_time') }}" required>
                        </div>

                        <div class="tt-field">
                            <label for="vehicle">Vehicle (Auto)</label>
                            <select id="vehicle" class="tt-select" disabled>
                                <option>Select Vehicle</option>
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="seat_number">Seat Number (Optional)</label>
                            <input type="text" id="seat_number" name="seat_number" class="tt-input"
                                   placeholder="e.g. 12" value="{{ old('seat_number') }}">
                        </div>
                    </div>
                </x-card>
            </div>

            {{-- PAYMENT & TICKET OPTIONS --}}
            <div class="nb-cell">
                <x-card title="Payment & Ticket Options" icon="bi-credit-card">
                    <div class="nb-fields">
                        <div class="tt-field">
                            <label for="payment_method">Payment Method <span class="nb-req">*</span></label>
                            <select id="payment_method" name="payment_method" class="tt-select" required>
                                <option value="">Select Payment Method</option>
                                @foreach (['Cash', 'GCash', 'Bank Transfer'] as $method)
                                    <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="tt-field">
                            <label for="discount">Apply Discount</label>
                            <select id="discount" name="discount" class="tt-select">
                                <option value="0">None</option>
                                <option value="20">Student / Senior Citizen / PWD - 20%</option>
                            </select>
                        </div>

                        <label class="nb-check nb-full" for="generate_qr">
                            <input type="checkbox" id="generate_qr" name="generate_qr" value="1" checked>
                            Generate QR Code Ticket
                        </label>
                    </div>
                </x-card>
            </div>

            {{-- BOOKING SUMMARY --}}
            <div class="nb-cell">
                <x-card title="Booking Summary" icon="bi-list-ul">
                    <div class="nb-summary-row"><span>Passenger:</span><strong id="summaryPassenger">-</strong></div>
                    <div class="nb-summary-row"><span>Route:</span><strong id="summaryRoute">-</strong></div>
                    <div class="nb-summary-row"><span>Departure:</span><strong id="summaryDeparture">-</strong></div>
                    <div class="nb-summary-row"><span>Payment:</span><strong id="summaryPayment">-</strong></div>

                    <div class="nb-total">
                        <span>Total Fare:</span>
                        <strong id="totalFare">₱0.00</strong>
                    </div>
                </x-card>
            </div>
        </div>

        <div class="nb-actions">
            <a href="{{ route('tickets.bookings') }}" class="tt-btn nb-cancel">
                <i class="bi bi-arrow-left"></i> Cancel
            </a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-save"></i> Create Booking
            </button>
        </div>
    </form>

    <style>
        .nb-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
        .nb-cell > * { height: 100%; }
        .nb-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
        .nb-full { grid-column: 1 / -1; }
        .nb-req { color: #dc2626; }
        .nb-check { display: flex; align-items: center; gap: .5rem; font-weight: 500; cursor: pointer; }
        .nb-summary-row { display: flex; justify-content: space-between; padding: .55rem 0; border-bottom: 1px solid #e3ecf7; font-size: .92rem; }
        .nb-total { display: flex; justify-content: space-between; align-items: center; margin-top: .9rem; padding: .8rem 1rem; background: #e4eefb; border-radius: 8px; font-size: 1.05rem; }
        .nb-total strong { color: #0a4a9e; }
        .nb-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #e3ecf7; }
        .nb-cancel { background: #cbd5e1; color: #1e293b; text-decoration: none; }
        .nb-cancel:hover { background: #b6c2d3; color: #1e293b; }
        .nb-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .nb-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .nb-grid, .nb-fields { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passenger = document.getElementById('passenger_name');
            const route     = document.getElementById('route');
            const date      = document.getElementById('departure_date');
            const time      = document.getElementById('departure_time');
            const payment   = document.getElementById('payment_method');
            const discount  = document.getElementById('discount');

            function updateSummary() {
                document.getElementById('summaryPassenger').textContent = passenger.value || '-';
                document.getElementById('summaryRoute').textContent = route.value || '-';
                document.getElementById('summaryDeparture').textContent =
                    date.value && time.value ? date.value + ' ' + time.value : '-';
                document.getElementById('summaryPayment').textContent = payment.value || '-';

                const selected = route.options[route.selectedIndex];
                const fare = Number(selected.dataset.fare || 0);
                const off = Number(discount.value || 0);
                const total = fare - (fare * off / 100);

                document.getElementById('totalFare').textContent = '₱' + total.toFixed(2);
            }

            [passenger, route, date, time, payment, discount].forEach(function (field) {
                field.addEventListener('input', updateSummary);
                field.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
@endsection