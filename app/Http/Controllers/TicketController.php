<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    // =====================================================
    // BOOKINGS
    // =====================================================

    public function bookings()
    {
        $bookings = [
            ['id' => 'BK-001', 'passenger' => 'Juan Dela Cruz', 'route' => 'Manila - Baguio', 'departure' => '08:00 AM', 'seat' => '12', 'status' => 'Confirmed'],
            ['id' => 'BK-002', 'passenger' => 'Maria Santos', 'route' => 'Manila - Cebu', 'departure' => '09:30 AM', 'seat' => '08', 'status' => 'Pending'],
            ['id' => 'BK-003', 'passenger' => 'Jose Reyes', 'route' => 'Cavite - Baguio', 'departure' => '10:00 AM', 'seat' => '15', 'status' => 'Confirmed'],
            ['id' => 'BK-004', 'passenger' => 'Ana Lopez', 'route' => 'Manila - Baguio', 'departure' => '11:00 AM', 'seat' => '05', 'status' => 'Cancelled'],
            ['id' => 'BK-005', 'passenger' => 'Pedro Garcia', 'route' => 'Cavite - Baguio', 'departure' => '12:00 PM', 'seat' => '20', 'status' => 'Confirmed'],
            ['id' => 'BK-006', 'passenger' => 'Liza Mendoza', 'route' => 'Manila - Dagupan', 'departure' => '01:00 PM', 'seat' => '03', 'status' => 'Confirmed'],
        ];

        // Include bookings submitted through the New Booking form
        $newBookings = session('new_bookings', []);

        $bookings = array_merge($bookings, $newBookings);

        return view('pages.tickets.bookings', [
            'bookings' => $bookings,
            'routes' => collect($bookings)->pluck('route')->unique(),
        ]);
    }

    // Display New Booking Form
    public function createBooking()
    {
        $routes = [
            'Manila - Baguio'  => 450,
            'Manila - Cebu'    => 350,
            'Cavite - Baguio'  => 500,
            'Manila - Dagupan' => 450,
        ];

        $destinations = [
            'Baguio',
            'Cebu',
            'Cavite',
            'Dagupan',
        ];

        return view('pages.tickets.new-booking', compact(
            'routes',
            'destinations'
        ));
    }

    // Save New Booking
    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'passenger_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'passenger_type' => 'required|string|max:50',
            'route' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_date' => 'required|date|after_or_equal:today',
            'departure_time' => 'required',
            'seat_number' => 'nullable|string|max:20',
            'payment_method' => 'required|string|max:50',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        $newBookings = session('new_bookings', []);

        $bookingNumber = count($newBookings) + 7;

        $newBooking = [
            'id' => 'BK-' . str_pad($bookingNumber, 3, '0', STR_PAD_LEFT),
            'passenger' => $validated['passenger_name'],
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'] ?? null,
            'passenger_type' => $validated['passenger_type'],
            'route' => $validated['route'],
            'destination' => $validated['destination'],
            'departure_date' => $validated['departure_date'],
            'departure' => date('h:i A', strtotime($validated['departure_time'])),
            'seat' => $validated['seat_number'] ?? '-',
            'payment_method' => $validated['payment_method'],
            'discount' => $validated['discount'] ?? 0,
            'status' => 'Pending',
        ];

        $newBookings[] = $newBooking;

        session(['new_bookings' => $newBookings]);

        return redirect()
            ->route('tickets.bookings')
            ->with('success', 'New booking created successfully!');
    }

    // =====================================================
    // REFUNDS
    // =====================================================

    public function refunds()
    {
        $refunds = [
            ['ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'route' => 'Manila - Baguio', 'date' => '2025-06-01', 'amount' => 450, 'status' => 'Pending'],
            ['ticket' => 'TK-002', 'passenger' => 'Maria Santos', 'route' => 'Manila - Cebu', 'date' => '2025-06-01', 'amount' => 350, 'status' => 'Refunded'],
            ['ticket' => 'TK-003', 'passenger' => 'Jose Reyes', 'route' => 'Cavite - Baguio', 'date' => '2025-06-02', 'amount' => 500, 'status' => 'Pending'],
            ['ticket' => 'TK-004', 'passenger' => 'Ana Lopez', 'route' => 'Manila - Baguio', 'date' => '2025-06-02', 'amount' => 450, 'status' => 'Refunded'],
            ['ticket' => 'TK-005', 'passenger' => 'Pedro Garcia', 'route' => 'Cavite - Baguio', 'date' => '2025-06-03', 'amount' => 600, 'status' => 'Refunded'],
            ['ticket' => 'TK-006', 'passenger' => 'Liza Mendoza', 'route' => 'Manila - Dagupan', 'date' => '2025-06-03', 'amount' => 450, 'status' => 'Pending'],
        ];

        // Include refunds submitted through the Process Refund form
        $refunds = array_merge($refunds, session('new_refunds', []));

        return view('pages.tickets.refunds', [
            'refunds' => $refunds,
            'statuses' => ['Pending', 'Refunded']
        ]);
    }

    // Display Process Refund Form
    public function createRefund()
    {
        $tickets = [
            ['ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'route' => 'Manila - Baguio',  'fare' => 450],
            ['ticket' => 'TK-002', 'passenger' => 'Maria Santos',   'route' => 'Manila - Cebu',    'fare' => 350],
            ['ticket' => 'TK-003', 'passenger' => 'Jose Reyes',     'route' => 'Cavite - Baguio',  'fare' => 500],
            ['ticket' => 'TK-004', 'passenger' => 'Ana Lopez',      'route' => 'Manila - Baguio',  'fare' => 450],
            ['ticket' => 'TK-005', 'passenger' => 'Pedro Garcia',   'route' => 'Cavite - Baguio',  'fare' => 600],
            ['ticket' => 'TK-006', 'passenger' => 'Liza Mendoza',   'route' => 'Manila - Dagupan', 'fare' => 450],
        ];

        return view('pages.tickets.process-refund', compact('tickets'));
    }

    // Save Refund
    public function storeRefund(Request $request)
    {
        $validated = $request->validate([
            'ticket'         => 'required|string|max:20',
            'passenger'      => 'required|string|max:255',
            'route'          => 'required|string|max:255',
            'date'           => 'required|date',
            'refund_percent' => 'required|numeric|min:0|max:100',
            'amount'         => 'required|numeric|min:0',
            'status'         => 'required|in:Pending,Refunded',
            'reason'         => 'required|string|max:500',
        ]);

        $newRefunds = session('new_refunds', []);

        $newRefunds[] = [
            'ticket'    => $validated['ticket'],
            'passenger' => $validated['passenger'],
            'route'     => $validated['route'],
            'date'      => $validated['date'],
            'amount'    => $validated['amount'],
            'status'    => $validated['status'],
            'reason'    => $validated['reason'],
        ];

        session(['new_refunds' => $newRefunds]);

        return redirect()
            ->route('tickets.refunds')
            ->with('success', 'Refund processed successfully!');
    }

    // =====================================================
    // PAYMENTS
    // =====================================================

        // =====================================================
    // PAYMENTS
    // =====================================================

    public function payments()
    {
        $payments = [
            ['id' => 'PY-001', 'ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'method' => 'Cash', 'amount' => 450, 'status' => 'Completed', 'date' => '2025-06-01'],
            ['id' => 'PY-002', 'ticket' => 'TK-002', 'passenger' => 'Maria Santos', 'method' => 'GCash', 'amount' => 350, 'status' => 'Pending', 'date' => '2025-06-01'],
            ['id' => 'PY-003', 'ticket' => 'TK-003', 'passenger' => 'Jose Reyes', 'method' => 'Pay Maya', 'amount' => 500, 'status' => 'Completed', 'date' => '2025-06-01'],
            ['id' => 'PY-004', 'ticket' => 'TK-004', 'passenger' => 'Ana Lopez', 'method' => 'Cash', 'amount' => 450, 'status' => 'Completed', 'date' => '2025-06-01'],
            ['id' => 'PY-005', 'ticket' => 'TK-005', 'passenger' => 'Pedro Garcia', 'method' => 'GCash', 'amount' => 600, 'status' => 'Pending', 'date' => '2025-06-01'],
            ['id' => 'PY-006', 'ticket' => 'TK-006', 'passenger' => 'Liza Mendoza', 'method' => 'Cash', 'amount' => 450, 'status' => 'Completed', 'date' => '2025-06-01'],
        ];

        // Include payments submitted through the New Payment form
        $payments = array_merge($payments, session('new_payments', []));

        return view('pages.tickets.payments', [
            'payments' => $payments,
            'methods' => ['Cash', 'GCash', 'Pay Maya'],
            'statuses' => ['Completed', 'Pending'],
        ]);
    }

    // Display New Payment Form
    public function createPayment()
    {
        $tickets = [
            ['ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'fare' => 450],
            ['ticket' => 'TK-002', 'passenger' => 'Maria Santos',   'fare' => 350],
            ['ticket' => 'TK-003', 'passenger' => 'Jose Reyes',     'fare' => 500],
            ['ticket' => 'TK-004', 'passenger' => 'Ana Lopez',      'fare' => 450],
            ['ticket' => 'TK-005', 'passenger' => 'Pedro Garcia',   'fare' => 600],
            ['ticket' => 'TK-006', 'passenger' => 'Liza Mendoza',   'fare' => 450],
        ];

        // 6 sample payments exist, so the next ID continues from there
        $nextId = 'PY-' . str_pad(count(session('new_payments', [])) + 7, 3, '0', STR_PAD_LEFT);

        return view('pages.tickets.new-payment', [
            'tickets' => $tickets,
            'methods' => ['Cash', 'GCash', 'Pay Maya'],
            'nextId'  => $nextId,
        ]);
    }

    // Save New Payment
    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'ticket'    => 'required|string|max:20',
            'passenger' => 'required|string|max:255',
            'date'      => 'required|date',
            'method'    => 'required|in:Cash,GCash,Pay Maya',
            'amount'    => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:100',
            'status'    => 'required|in:Pending,Completed',
            'notes'     => 'nullable|string|max:500',
        ]);

        $newPayments = session('new_payments', []);

        $newPayments[] = [
            'id'        => 'PY-' . str_pad(count($newPayments) + 7, 3, '0', STR_PAD_LEFT),
            'ticket'    => $validated['ticket'],
            'passenger' => $validated['passenger'],
            'method'    => $validated['method'],
            'amount'    => $validated['amount'],
            'status'    => $validated['status'],
            'date'      => $validated['date'],
            'reference' => $validated['reference'] ?? null,
            'notes'     => $validated['notes'] ?? null,
        ];

        session(['new_payments' => $newPayments]);

        return redirect()
            ->route('tickets.payments')
            ->with('success', 'Payment saved successfully!');
    }
    // =====================================================
    // BOARDING MANIFEST
    // =====================================================

    private function manifestData(): array
    {
        return [
            ['ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'route' => 'Manila - Baguio', 'departure' => '08:00 AM', 'seat' => '12', 'status' => 'Boarded'],
            ['ticket' => 'TK-002', 'passenger' => 'Maria Santos', 'route' => 'Manila - Cebu', 'departure' => '09:30 AM', 'seat' => '08', 'status' => 'Pending'],
            ['ticket' => 'TK-003', 'passenger' => 'Jose Reyes', 'route' => 'Cavite - Baguio', 'departure' => '10:00 AM', 'seat' => '15', 'status' => 'Boarded'],
            ['ticket' => 'TK-004', 'passenger' => 'Ana Lopez', 'route' => 'Manila - Baguio', 'departure' => '11:00 AM', 'seat' => '05', 'status' => 'Pending'],
            ['ticket' => 'TK-005', 'passenger' => 'Pedro Garcia', 'route' => 'Cavite - Baguio', 'departure' => '12:00 PM', 'seat' => '20', 'status' => 'Boarded'],
            ['ticket' => 'TK-006', 'passenger' => 'Liza Mendoza', 'route' => 'Manila - Dagupan', 'departure' => '01:00 PM', 'seat' => '03', 'status' => 'Boarded'],
        ];
    }

    public function manifest()
    {
        $manifest = $this->manifestData();

        return view('pages.tickets.manifest', [
            'manifest' => $manifest,
            'routes' => collect($manifest)->pluck('route')->unique(),
        ]);
    }

    // Print Manifest
    public function printManifest()
    {
        $manifest = $this->manifestData();

        $trip = [
            'ticket' => $manifest[0]['ticket'],
            'route'  => $manifest[0]['route'],
            'date'   => now()->format('M d, Y'),
            'time'   => $manifest[0]['departure'],
            'bus'    => '12',
        ];

        return view('pages.tickets.print-manifest', [
            'manifest'  => $manifest,
            'trip'      => $trip,
            'generated' => now(),
        ]);
    }
}
