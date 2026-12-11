@extends('layouts.user')
@section('title', 'My Bookings')

@section('content')
    <x-page-banner title="My Bookings" subtitle="View and manage your reservations. Check status or cancel your bookings." />

    <div class="pp-stats">
        <x-pp.stat label="Total Bookings"  :value="$stats['total']"     icon="bi-ticket-perforated" color="blue" />
        <x-pp.stat label="Completed Trips" :value="$stats['completed']" icon="bi-check-circle"       color="green" />
        <x-pp.stat label="Upcoming Trips"  :value="$stats['upcoming']"  icon="bi-clock"               color="purple" />
        <x-pp.stat label="Cancelled"       :value="$stats['cancelled']" icon="bi-x-circle"            color="red" />
    </div>

    <style>
      .bk-actions{display:flex;flex-direction:column;gap:4px;width:84px}
      .bk-btn{display:flex;align-items:center;justify-content:center;gap:4px;width:100%;height:22px;padding:0 8px;
              font-size:11px;font-weight:700;border:0;border-radius:6px;cursor:pointer;text-decoration:none;box-sizing:border-box}
      .bk-btn--receipt{background:#0a7cff;color:#fff}
      .bk-btn--complete{background:#16a34a;color:#fff}
      .bk-btn--cancel{background:#ef4444;color:#fff}
      .bk-btn--locked{background:#fca5a5;color:#fff;cursor:not-allowed;pointer-events:none}
      .bk-btn--proof{background:#e8f1ff;color:#0b55a8}
      .bk-btn--waiting{background:#cbd5e1;color:#fff;cursor:not-allowed}
      .bk-actions form{margin:0}
      .bk-status{display:flex;flex-direction:column;align-items:flex-start;gap:4px}
      .bk-pay{font-size:13px;color:#64748b;white-space:nowrap}
      dialog.bk-modal{border:0;border-radius:14px;padding:22px;width:min(440px,92vw);box-shadow:0 20px 45px rgba(11,46,107,.3)}
      dialog.bk-modal::backdrop{background:rgba(6,30,70,.5)}
      .bk-modal label{display:block;font-size:12px;font-weight:600;color:#0b2e6b;margin:12px 0 4px}
      .bk-modal input{width:100%;padding:10px 12px;border:1px solid #dbeefa;background:#f1f9fe;border-radius:10px;font:inherit;box-sizing:border-box}
      .bk-modal .row{display:flex;gap:8px;margin-top:18px}
      .bk-modal .row .bk-btn{width:auto;flex:1;height:34px;font-size:13px}
    </style>

    <x-card title="Recent Bookings" icon="bi-ticket-perforated">
        <x-slot:actions><a href="{{ route('user.bookings.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Book a Trip</a></x-slot:actions>
        <div class="tt-table-wrap"><table class="tt-table">
            <thead><tr><th>Booking ID</th><th>Route</th><th>Departure</th><th>Seat</th><th>Fare</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($tickets as $t)
                @php
                    $isGcash   = strtolower((string) $t->payment_method) === 'gcash';
                    $isPaid    = $t->is_paid || strtolower((string) $t->payment_status) === 'paid';
                    $locked    = $isGcash && ! $isPaid;
                @endphp
                <tr>
                    <td>#{{ $t->ticket_no }}</td>
                    <td>{{ $t->route }}</td>
                    <td>{{ $t->trip ? $t->trip->trip_date->format('M j, Y') . ' ' . \Carbon\Carbon::parse($t->trip->departure_time)->format('h:i A') : '—' }}</td>
                    <td>{{ $t->seat_no ?? '—' }}</td>
                    <td>₱{{ number_format($t->amount, 2) }}</td>
                    <td>
                        <div class="bk-status">
                            @if ($t->status === 'cancelled')
                                <x-status-badge status="Cancelled" />
                                @if ($isGcash)
                                    <small style="color:#6f93b8">Refund: Pending</small>
                                @else
                                    <small style="color:#6f93b8">Cash – no refund</small>
                                @endif
                            @elseif ($t->status === 'refunded')
                                <x-status-badge status="Refunded" />
                                @if ($t->refund_reference)<small style="color:#6f93b8">Ref {{ $t->refund_reference }}</small>@endif
                            @else
                                <x-status-badge :status="ucfirst($t->status)" />
                                <div class="bk-pay">
                                    {{ $t->payment_method }} ·
                                    <strong style="color: {{ $isPaid ? '#16a34a' : '#d97706' }}">{{ $isPaid ? 'Paid' : ($isGcash ? 'For verification' : 'Unpaid') }}</strong>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="bk-actions">
                            @if (in_array($t->status, ['cancelled', 'refunded']))
                                <span class="bk-btn bk-btn--locked" title="Receipt is not available for cancelled bookings"><i class="bi bi-receipt"></i> Receipt</span>
                                @if ($t->status === 'refunded' && $t->refund_proof)
                                    <a href="{{ asset('storage/' . $t->refund_proof) }}" target="_blank" class="bk-btn bk-btn--proof">
                                        <i class="bi bi-image"></i> Refund Proof
                                    </a>
                                @endif
                            @else
                                @if ($locked)
                                    <button type="button" class="bk-btn bk-btn--waiting" disabled title="Waiting for the company to confirm your GCash payment"><i class="bi bi-lock"></i> Receipt</button>
                                @else
                                    <a href="{{ route('user.bookings.receipt', $t) }}" class="bk-btn bk-btn--receipt"><i class="bi bi-receipt"></i> Receipt</a>
                                @endif

                                @if (in_array($t->status, ['confirmed', 'pending']))
                                    <form method="POST" action="{{ route('user.bookings.complete', $t) }}" onsubmit="return confirm('Mark this booking as completed?')">
                                        @csrf
                                        <button type="submit" class="bk-btn bk-btn--complete"><i class="bi bi-check-circle"></i> Complete</button>
                                    </form>

                                    @if ($isGcash)
                                        {{-- GCash: open the refund-details modal --}}
                                        <button type="button" class="bk-btn bk-btn--cancel"
                                                onclick="document.getElementById('cancel-{{ $t->id }}').showModal()">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('user.bookings.cancel', $t) }}"
                                              onsubmit="return confirm('Cancel this booking? You paid in cash, so no refund is needed.')">
                                            @csrf
                                            <button type="submit" class="bk-btn bk-btn--cancel"><i class="bi bi-x-circle"></i> Cancel</button>
                                        </form>
                                    @endif
                                @endif
                            @endif
                        </div>

                        @if ($isGcash && in_array($t->status, ['confirmed', 'pending']))
                        <dialog class="bk-modal" id="cancel-{{ $t->id }}">
                            <h3 style="color:#0b3f8f;margin-bottom:4px">Cancel booking #{{ $t->ticket_no }}</h3>
                            <p style="font-size:13px;color:#64748b">You paid with GCash. Tell us where to send your refund of
                               <strong>₱{{ number_format($t->amount, 2) }}</strong>.</p>

                            <form method="POST" action="{{ route('user.bookings.cancel', $t) }}" enctype="multipart/form-data">
                                @csrf
                                <label>Your GCash name</label>
                                <input name="refund_gcash_name" value="{{ $t->user?->name ?? auth()->user()->name }}" required>

                                <label>Your GCash number</label>
                                <input name="refund_gcash_number" value="{{ $t->payer_number }}" placeholder="09171234567" required>

                                <label>Your GCash QR code (optional)</label>
                                <input type="file" name="refund_gcash_qr" accept="image/*">

                                <div class="row">
                                    <button type="button" class="bk-btn bk-btn--proof" onclick="this.closest('dialog').close()">Back</button>
                                    <button type="submit" class="bk-btn bk-btn--cancel">Cancel &amp; Request Refund</button>
                                </div>
                            </form>
                        </dialog>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="tt-empty">You have no bookings yet.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </x-card>

    <div class="pp-grid">
        <x-card title="Booking Summary" icon="bi-pie-chart"><x-pp.donut :data="$summary" label="Total Bookings" /></x-card>
        <x-card title="Quick Actions" icon="bi-link-45deg">
            <x-pp.quick :items="[
                ['Book a Trip', route('user.bookings.create'), 'bi-bus-front',  'blue'],
                ['View Trips',  route('user.trips'),           'bi-ticket-perforated', 'green'],
                ['View Routes', route('user.routes'),          'bi-geo-alt',    'purple'],
                ['Announcements', route('user.announcements'), 'bi-megaphone',  'red'],
            ]" />
        </x-card>
    </div>
@endsection