<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index()
    {
        $user    = auth()->user();
        $tickets = $user->tickets()->with('trip')->latest('issued_at')->get();

        $stats = [
            'total'     => $tickets->count(),
            'completed' => $tickets->whereIn('status', ['boarded', 'completed'])->count(),
            'upcoming'  => $tickets->filter(fn ($t) => in_array($t->status, ['confirmed', 'pending']) && $t->trip && $t->trip->trip_date >= now()->startOfDay())->count(),
            'cancelled' => $tickets->whereIn('status', ['cancelled', 'refunded'])->count(),
        ];

        $summary = $tickets->groupBy('status')->map->count();

        return view('user.bookings.index', compact('tickets', 'stats', 'summary'));
    }

    public function create(Request $request)
    {
        $trips = Trip::with('vehicle')
            ->whereNotIn('status', ['cancelled', 'departed'])
            ->whereDate('trip_date', '>=', now()->startOfDay())
            ->orderBy('trip_date')->orderBy('departure_time')
            ->get();

        // Booking code shown to the passenger, used as the GCash payment note
        do {
            $bookingCode = 'TBK-' . strtoupper(Str::random(6));
        } while (Ticket::where('ticket_no', $bookingCode)->exists());

        return view('user.bookings.create', [
            'trips'       => $trips,
            'selected'    => $request->query('trip'),
            'bookingCode' => old('ticket_no', $bookingCode),
            'gcash'       => config('terminaltrack.gcash'),
            'gcashQr'     => file_exists(public_path(config('terminaltrack.gcash.qr'))) ? asset(config('terminaltrack.gcash.qr')) : null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'trip_id'        => ['required', 'exists:trips,id'],
            'seat_no'        => ['required', 'string', 'max:8'],
            'payment_method' => ['required', 'in:Cash,GCash,Card'],
            'ticket_no'      => ['nullable', 'regex:/^TBK-[A-Z0-9]{6}$/'],
            // GCash details are only required when paying by GCash
            'payer_number'      => ['required_if:payment_method,GCash', 'nullable', 'regex:/^(09|\+639)\d{9}$/'],
            'payment_reference' => ['nullable', 'regex:/^\d{10,16}$/'],
            'payment_proof'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'payer_number.required_if' => 'Enter the GCash number you paid from.',
            'payer_number.regex'       => 'Enter a valid GCash number, e.g. 09171234567.',
            'payment_reference.regex'  => 'The GCash reference number should be 10–16 digits.',
            'payment_proof.image'      => 'The proof must be an image (JPG, PNG or WEBP).',
            'payment_proof.max'        => 'The screenshot must be 2 MB or smaller.',
        ]);

        // GCash needs at least one proof of payment: reference number or screenshot
        if ($data['payment_method'] === 'GCash' && empty($data['payment_reference']) && ! $request->hasFile('payment_proof')) {
            throw ValidationException::withMessages([
                'payment_reference' => 'Enter the GCash reference number or upload a screenshot of your payment.',
            ]);
        }

        $trip = Trip::with('vehicle')->findOrFail($data['trip_id']);

        if (in_array($trip->status, ['cancelled', 'departed'])) {
            throw ValidationException::withMessages(['trip_id' => 'This trip is no longer open for booking.']);
        }

        $seat  = strtoupper(trim($data['seat_no']));
        $taken = Ticket::where('trip_id', $trip->id)->where('seat_no', $seat)->whereNotIn('status', ['cancelled', 'refunded'])->exists();
        if ($taken) {
            throw ValidationException::withMessages(['seat_no' => "Seat {$seat} is already taken."]);
        }

        // "seats" holds the real seat count; "capacity" is only a fallback
        $capacity = (int) ($trip->vehicle?->seats ?: $trip->vehicle?->capacity);

        $booked = Ticket::where('trip_id', $trip->id)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->count();

        if ($capacity > 0 && $booked >= $capacity) {
            throw ValidationException::withMessages(['trip_id' => 'This trip is fully booked.']);
        }

        // Use the code shown on the form, unless it is missing or already taken
        $no = $data['ticket_no'] ?? null;
        if (! $no || Ticket::where('ticket_no', $no)->exists()) {
            do {
                $no = 'TBK-' . strtoupper(Str::random(6));
            } while (Ticket::where('ticket_no', $no)->exists());
        }

        $isGcash = $data['payment_method'] === 'GCash';
        $proof   = ($isGcash && $request->hasFile('payment_proof'))
            ? $request->file('payment_proof')->store('payment-proofs', 'public')
            : null;

        Ticket::create([
            'ticket_no'         => $no,
            'user_id'           => $request->user()->id,
            'trip_id'           => $trip->id,
            'seat_no'           => $seat,
            'passenger_name'    => $request->user()->name,
            'route'             => $trip->route,
            'amount'            => $trip->fare, 
            'payment_method'    => $data['payment_method'],
            'payer_number'      => $isGcash ? $data['payer_number'] : null,
            'payment_reference' => $isGcash ? ($data['payment_reference'] ?? null) : null,
            'payment_proof'     => $proof,
            'status'            => 'confirmed',
            'payment_status'    => 'unpaid',
            'issued_at'         => now(),
        ]);

        $ticket = Ticket::where('ticket_no', $no)->firstOrFail();

        return redirect()->route('user.bookings.receipt', $ticket)->with('success', "Booking {$no} confirmed.");
    }

    public function receipt(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        // A cancelled / refunded booking no longer has a receipt
        if (in_array(strtolower((string) $ticket->status), ['cancelled', 'canceled', 'refunded'], true)) {
            return redirect()->route('user.bookings.index')->with('error', 'This booking was cancelled, so its receipt is no longer available.');
        }

        // GCash receipt is released only after the company confirms the payment
        $isPaid = $ticket->is_paid || strtolower((string) $ticket->payment_status) === 'paid';

        if (strtolower((string) $ticket->payment_method) === 'gcash' && ! $isPaid) {
            return redirect()->route('user.bookings.index')
                ->with('error', 'Your GCash payment is still waiting for company confirmation. The receipt will be available once it is marked as paid.');
        }

        $ticket->load('trip.vehicle');

        return view('user.bookings.receipt', compact('ticket'));
    }

    public function cancel(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        if (! in_array($ticket->status, ['confirmed', 'pending'])) {
            return back()->with('error', 'This booking can no longer be cancelled.');
        }

        $isGcash = strtolower((string) $ticket->payment_method) === 'gcash';

        // CASH: nothing to refund, just cancel
        if (! $isGcash) {
            $ticket->forceFill(['status' => 'cancelled', 'cancelled_at' => now()])->save();

            return back()->with('success', "Booking {$ticket->ticket_no} cancelled. No refund is needed because you paid in cash.");
        }

        // GCASH: we need where to send the refund
        $data = $request->validate([
            'refund_gcash_name'   => ['required', 'string', 'max:100'],
            'refund_gcash_number' => ['required', 'regex:/^(09|\+639)\d{9}$/'],
            'refund_gcash_qr'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'refund_gcash_number.regex' => 'Enter a valid GCash number, e.g. 09171234567.',
            'refund_gcash_qr.image'     => 'The QR code must be an image (JPG, PNG or WEBP).',
        ]);

        $qr = $request->hasFile('refund_gcash_qr')
            ? $request->file('refund_gcash_qr')->store('refund-qr', 'public')
            : null;

        $ticket->forceFill([
            'status'              => 'cancelled',
            'cancelled_at'        => now(),
            'refund_gcash_name'   => $data['refund_gcash_name'],
            'refund_gcash_number' => $data['refund_gcash_number'],
            'refund_gcash_qr'     => $qr,
        ])->save();

        return back()->with('success', "Booking {$ticket->ticket_no} cancelled. Your refund is now pending.");
    }

    public function complete(Ticket $ticket)
    {
        abort_unless($ticket->user_id === auth()->id(), 403);   

        if (in_array(strtolower((string) $ticket->status), ['cancelled', 'canceled', 'completed'], true)) {
            return back()->with('error', 'This booking can no longer be marked as completed.');
        }

        $ticket->update(['status' => 'completed']);

        return back()->with('success', 'Booking marked as completed. Thank you for riding with us!');
    }
}