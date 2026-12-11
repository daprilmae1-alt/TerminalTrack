@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
    <x-page-banner title="Booking Details" subtitle="Booking information for {{ $booking['id'] }}." />

    <div class="bv-grid">

        {{-- PASSENGER DETAILS --}}
        <div class="bv-cell">
            <x-card title="Passenger Details" icon="bi-person">
                <dl class="bv-details">
                    <div>
                        <dt>Booking ID</dt>
                        <dd>{{ $booking['id'] }}</dd>
                    </div>
                    <div>
                        <dt>Passenger Name</dt>
                        <dd>{{ $booking['passenger'] }}</dd>
                    </div>
                    <div>
                        <dt>Contact Number</dt>
                        <dd>{{ $booking['contact_number'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $booking['email'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Passenger Type</dt>
                        <dd>{{ $booking['passenger_type'] ?? 'Regular' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- TRIP DETAILS --}}
        <div class="bv-cell">
            <x-card title="Trip Details" icon="bi-bus-front">
                <dl class="bv-details">
                    <div>
                        <dt>Route</dt>
                        <dd>{{ $booking['route'] }}</dd>
                    </div>
                    <div>
                        <dt>Destination</dt>
                        <dd>{{ $booking['destination'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Departure Date</dt>
                        <dd>{{ $booking['departure_date'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Departure Time</dt>
                        <dd>{{ $booking['departure'] }}</dd>
                    </div>
                    <div>
                        <dt>Seat No.</dt>
                        <dd>{{ $booking['seat'] }}</dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd><x-status-badge :status="$booking['status']" /></dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- PAYMENT DETAILS --}}
        <div class="bv-cell bv-wide">
            <x-card title="Payment Details" icon="bi-cash-coin">
                <dl class="bv-details bv-details--3">
                    <div>
                        <dt>Payment Method</dt>
                        <dd>{{ $booking['payment_method'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Discount</dt>
                        <dd>{{ $booking['discount'] ?? 0 }}%</dd>
                    </div>
                    <div>
                        <dt>Fare</dt>
                        <dd>{{ $fare !== null ? '₱' . number_format($fare, 2) : '-' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>

    <div class="bv-actions">
        <a href="{{ route('tickets.bookings') }}" class="tt-btn bv-back">
            <i class="bi bi-arrow-left"></i> Back to Bookings
        </a>
    </div>
@endsection