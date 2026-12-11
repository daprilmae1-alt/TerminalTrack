@extends('layouts.app')

@section('title', 'Refund Details')

@section('content')
    <x-page-banner title="Refund Details" subtitle="Cancellation and refund information for {{ $refund['ticket'] }}." />

    <div class="rf-grid">

        {{-- TICKET DETAILS --}}
        <div class="rf-cell">
            <x-card title="Ticket Details" icon="bi-ticket-perforated">
                <dl class="rf-details">
                    <div>
                        <dt>Ticket No.</dt>
                        <dd>{{ $refund['ticket'] }}</dd>
                    </div>
                    <div>
                        <dt>Passenger Name</dt>
                        <dd>{{ $refund['passenger'] }}</dd>
                    </div>
                    <div>
                        <dt>Route</dt>
                        <dd>{{ $refund['route'] }}</dd>
                    </div>
                    <div>
                        <dt>Original Fare</dt>
                        <dd>₱{{ number_format($fare, 2) }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- REFUND DETAILS --}}
        <div class="rf-cell">
            <x-card title="Refund Details" icon="bi-cash-coin">
                <dl class="rf-details">
                    <div>
                        <dt>Cancellation Date</dt>
                        <dd>{{ $refund['date'] }}</dd>
                    </div>
                    <div>
                        <dt>Refund Percentage</dt>
                        <dd>{{ $percent }}%</dd>
                    </div>
                    <div>
                        <dt>Refund Amount</dt>
                        <dd>₱{{ number_format($refund['amount'], 2) }}</dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd><x-status-badge :status="$refund['status']" /></dd>
                    </div>
                    <div class="rf-full">
                        <dt>Reason for Cancellation</dt>
                        <dd>{{ $refund['reason'] ?? 'No reason recorded.' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>

    <div class="rf-actions">
        <a href="{{ route('tickets.refunds') }}" class="tt-btn rf-back">
            <i class="bi bi-arrow-left"></i> Back to Refunds
        </a>
    </div>
@endsection