@extends('layouts.user')
@section('title', 'Book a Trip')

@section('content')
    <x-page-banner title="Book a Trip" subtitle="Choose a trip, pick your seat and confirm your booking." />

    <form method="POST" action="{{ route('user.bookings.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="ticket_no" value="{{ $bookingCode }}">
        <x-card title="Booking Details" icon="bi-ticket-perforated">
            <div class="tt-form-grid tt-form-grid--2">
                <div class="tt-field" style="grid-column:1/-1">
                    <label for="trip_id">Trip</label>
                    <select id="trip_id" name="trip_id" class="tt-select" required>
                        <option value="">Select a trip…</option>
                        @foreach ($trips as $t)
                           @php $fare = $t->fare; @endphp
                            <option value="{{ $t->id }}"
                                    data-fare="{{ $fare !== null ? number_format($fare, 2) : '' }}"
                                    @selected(old('trip_id', $selected) == $t->id)>
                                {{ $t->route }} — {{ $t->trip_date->format('M j') }} {{ \Carbon\Carbon::parse($t->departure_time)->format('h:i A') }}
                                ({{ $t->vehicle?->plate_no }}) —
                                {{ $fare !== null ? '₱' . number_format($fare, 2) : 'Fare not set' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="seat_no">Seat No.</label>
                    <input id="seat_no" name="seat_no" class="tt-input" maxlength="8" placeholder="e.g. 12A" value="{{ old('seat_no') }}" required>
                </div>

                <div class="tt-field">
                    <label for="payment_method">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="tt-select">
                        @foreach (['Cash', 'GCash',] as $m)
                            <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- GCash payment details: only visible when GCash is selected --}}
                <div id="gcash-panel" class="gcash-panel" style="grid-column:1/-1" hidden>
                    <div class="gcash-panel__head"><i class="bi bi-phone"></i> Pay with GCash</div>

                    <div class="gcash-panel__body">
                        @if ($gcashQr)
                            <img class="gcash-panel__qr" src="{{ $gcashQr }}" alt="GCash QR code">
                        @endif

                        <dl class="gcash-panel__info">
                            <div><dt>Send to (GCash No.)</dt><dd>{{ $gcash['number'] }}</dd></div>
                            <div><dt>Account name</dt><dd>{{ $gcash['name'] }}</dd></div>
                            <div><dt>Amount to pay</dt><dd id="gcash-amount">Select a trip</dd></div>
                            <div><dt>Booking code (put this in the GCash message)</dt><dd>{{ $bookingCode }}</dd></div>
                        </dl>
                    </div>

                    <div class="tt-form-grid tt-form-grid--2" style="margin-top:12px">
                        <div class="tt-field">
                            <label for="payer_number">Your GCash Number</label>
                            <input id="payer_number" name="payer_number" class="tt-input" maxlength="13" inputmode="numeric" placeholder="09XXXXXXXXX" value="{{ old('payer_number') }}">
                            @error('payer_number') <div class="tt-hint tt-hint--warn">{{ $message }}</div> @enderror
                        </div>
                        <div class="tt-field">
                            <label for="payment_reference">GCash Reference No.</label>
                            <input id="payment_reference" name="payment_reference" class="tt-input" maxlength="16" inputmode="numeric" placeholder="13-digit reference from your receipt" value="{{ old('payment_reference') }}">
                            @error('payment_reference') <div class="tt-hint tt-hint--warn">{{ $message }}</div> @enderror
                        </div>

                        <div class="tt-field" style="grid-column:1/-1">
                            <label for="payment_proof">Payment Screenshot <span style="font-weight:400;color:#5a6f8f">(optional if you entered the reference no.)</span></label>
                            <input id="payment_proof" name="payment_proof" type="file" class="tt-input" accept="image/png,image/jpeg,image/webp">
                            @error('payment_proof') <div class="tt-hint tt-hint--warn">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <p class="gcash-panel__note">Send the exact amount first. Then enter the reference number from your GCash receipt, upload a screenshot of it, or both. At least one is required.</p>
                </div>
            </div>

            <div class="tt-form-actions tt-form-actions--end">
                <a href="{{ route('user.bookings.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button class="tt-btn tt-btn--primary" type="submit">Confirm Booking</button>
            </div>
        </x-card>
    </form>
@endsection

@push('styles')
<style>
    .gcash-panel{border:1px solid #cfe0ff;background:#f3f8ff;border-radius:12px;padding:16px}
    .gcash-panel[hidden]{display:none}
    .gcash-panel, .gcash-panel *{font-family:inherit}
    .gcash-panel__head{font-weight:700;color:#0a63d1;margin-bottom:12px;display:flex;gap:8px;align-items:center;font-size:15px}
    .gcash-panel__body{display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap}
    .gcash-panel__qr{width:150px;height:150px;object-fit:contain;background:#fff;border:1px solid #d7e3f7;border-radius:8px;padding:6px}
    .gcash-panel .gcash-panel__info{flex:1;min-width:240px;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 24px}
    .gcash-panel .gcash-panel__info dt{font-size:12px !important;font-weight:500;color:#5a6f8f;margin:0}
    .gcash-panel .gcash-panel__info dd{margin:2px 0 0;font-size:16px !important;font-weight:700;color:#0b2a5b;letter-spacing:.3px}
    .gcash-panel .gcash-panel__note{margin:12px 0 0;font-size:12px;color:#5a6f8f}
</style>
@endpush

@push('scripts')
<script>
    (function () {
        const method = document.getElementById('payment_method');
        const panel  = document.getElementById('gcash-panel');
        const trip   = document.getElementById('trip_id');
        const amount = document.getElementById('gcash-amount');
        const inputs = panel.querySelectorAll('input[name="payer_number"]');
        const ref    = document.getElementById('payment_reference');
        const proof  = document.getElementById('payment_proof');

        function sync() {
            const isGcash = method.value === 'GCash';
            panel.hidden = !isGcash;
            inputs.forEach(i => i.required = isGcash);

            // At least one proof of payment: reference number OR screenshot
            const missing = isGcash && !ref.value.trim() && !proof.files.length;
            ref.setCustomValidity(missing ? 'Enter the reference number or upload a screenshot.' : '');

            const opt = trip.options[trip.selectedIndex];
            amount.textContent = opt && opt.dataset.fare ? '₱' + opt.dataset.fare : 'Select a trip';
        }

        method.addEventListener('change', sync);
        trip.addEventListener('change', sync);
        ref.addEventListener('input', sync);
        proof.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush