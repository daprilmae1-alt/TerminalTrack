<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\{Booking, Transaction, Trip};
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('trip.route')->latest()->get();
        $by = $bookings->countBy('status');

        return view('user.bookings', [
            'bookings' => $bookings,
            'by' => $by,
            'upcoming' => ($by['Confirmed'] ?? 0) + ($by['Pending'] ?? 0),
            // only trips that have not left the terminal yet
            'trips' => Trip::with('route')->where('departure_at', '>=', now())->where('boarding_status', '!=', 'Departed')->orderBy('departure_at')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'seat_no' => ['required', 'regex:/^\d{1,2}[A-Da-d]$/'],
        ], ['seat_no.regex' => 'Seat must look like 12A (row number + letter A-D).']);

        $trip = Trip::with('vehicle')->findOrFail($data['trip_id']);
        $seat = strtoupper($data['seat_no']);
        $active = Booking::where('trip_id', $trip->id)->where('status', '!=', 'Cancelled');

        if ($trip->boarding_status === 'Departed') {
            return back()->withErrors(['trip_id' => 'That trip has already departed.'])->withInput();
        }
        if ((clone $active)->where('seat_no', $seat)->exists()) {
            return back()->withErrors(['seat_no' => "Seat $seat is already taken on that trip."])->withInput();
        }
        if ($trip->vehicle && (clone $active)->count() >= $trip->vehicle->seats) {
            return back()->withErrors(['trip_id' => 'That trip is fully booked.'])->withInput();
        }

        $b = $request->user()->bookings()->create(['trip_id' => $trip->id, 'seat_no' => $seat, 'status' => 'Pending']);
        $b->update(['code' => 'TBK-' . str_pad($b->id, 4, '0', STR_PAD_LEFT)]);

        // Company side: if the company priced this route for its vehicle, the booking becomes a ticket-sale record.
        if (($fare = $trip->fareFor()) !== null) {
            $b->update(['fare' => $fare]);
            Transaction::create([
                'company_id' => $trip->company_id, 'bus_route_id' => $trip->bus_route_id, 'vehicle_id' => $trip->vehicle_id,
                'booking_id' => $b->id, 'type' => 'Ticket Sales', 'amount' => $fare, 'status' => 'Completed', 'occurred_at' => now(),
            ]);
        }

        return back()->with('ok', "Booking #{$b->code} created.");
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_if(in_array($booking->status, ['Completed', 'Cancelled']), 422, 'This booking cannot be cancelled.');
        abort_if($booking->boarded_at, 422, 'You have already boarded this trip.');
        $booking->update(['status' => 'Cancelled']);
        Transaction::where('booking_id', $booking->id)->update(['status' => 'Cancelled']);   // takes it out of the company's sales

        return back()->with('ok', "Booking #{$booking->code} cancelled.");
    }
}
