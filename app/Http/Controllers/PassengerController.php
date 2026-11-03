<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PassengerController extends Controller
{
    // Sample data from the design – replace with Eloquent queries.

    public function index()
    {
        $passengers = [
            ['name' => 'Juan Dela Cruz', 'contact' => '09123456789', 'email' => 'juan@email.com',  'route' => 'Manila - Baguio',  'last_trip' => '2025-06-01', 'status' => 'Active'],
            ['name' => 'Maria Santos',   'contact' => '09123456788', 'email' => 'maria@email.com', 'route' => 'Manila - Cebu',    'last_trip' => '2025-06-01', 'status' => 'Active'],
            ['name' => 'Jose Reyes',     'contact' => '09123456787', 'email' => 'jose@email.com',  'route' => 'Cavite - Baguio',  'last_trip' => '2025-06-01', 'status' => 'Active'],
            ['name' => 'Ana Lopez',      'contact' => '09123456786', 'email' => 'ana@email.com',   'route' => 'Manila - Baguio',  'last_trip' => '2025-06-01', 'status' => 'Pending'],
            ['name' => 'Pedro Garcia',   'contact' => '09123456785', 'email' => 'pedro@email.com', 'route' => 'Cavite - Baguio',  'last_trip' => '2025-06-01', 'status' => 'Inactive'],
            ['name' => 'Liza Mendoza',   'contact' => '09123456784', 'email' => 'liza@email.com',  'route' => 'Manila - Dagupan', 'last_trip' => '2025-06-01', 'status' => 'Active'],
        ];

        // Include passengers submitted through the Add Passenger form
        $passengers = array_merge($passengers, session('new_passengers', []));

        return view('pages.passengers.index', [
            'passengers' => $passengers,
            'routes'     => collect($passengers)->pluck('route')->reject(fn ($r) => $r === '-')->unique(),
            'statuses'   => ['Active', 'Pending', 'Inactive'],
        ]);
    }

    // Display Add Passenger Form
    public function create()
    {
        $routes = [
            'Manila - Baguio',
            'Manila - Cebu',
            'Cavite - Baguio',
            'Manila - Dagupan',
        ];

        return view('pages.passengers.create', compact('routes'));
    }

    // Save New Passenger
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'contact'           => 'required|string|max:30',
            'email'             => 'nullable|email|max:255',
            'address'           => 'nullable|string|max:255',
            'gender'            => 'nullable|in:Male,Female,Other',
            'birthdate'         => 'nullable|date|before:today',
            'route'             => 'nullable|string|max:255',
            'status'            => 'required|in:Active,Inactive',
            'emergency_name'    => 'nullable|string|max:255',
            'emergency_contact' => 'nullable|string|max:30',
        ]);

        $newPassengers = session('new_passengers', []);

        $newPassengers[] = [
            'id'                => 'PS-' . str_pad(count($newPassengers) + 1, 3, '0', STR_PAD_LEFT),
            'name'              => $validated['name'],
            'contact'           => $validated['contact'],
            'email'             => $validated['email'] ?? '-',
            'route'             => $validated['route'] ?? '-',
            'last_trip'         => '-',
            'status'            => $validated['status'],
            'address'           => $validated['address'] ?? null,
            'gender'            => $validated['gender'] ?? null,
            'birthdate'         => $validated['birthdate'] ?? null,
            'emergency_name'    => $validated['emergency_name'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
        ];

        session(['new_passengers' => $newPassengers]);

        return redirect()
            ->route('passengers.index')
            ->with('success', 'Passenger added successfully!');
    }

    public function history()
    {
        $history = [
            ['ticket' => 'TK-001', 'passenger' => 'Juan Dela Cruz', 'route' => 'Manila - Baguio',  'departure' => '08:00 AM', 'seat' => '12', 'status' => 'Confirmed', 'date' => '2025-06-01'],
            ['ticket' => 'TK-002', 'passenger' => 'Maria Santos',   'route' => 'Manila - Cebu',    'departure' => '09:30 AM', 'seat' => '08', 'status' => 'Pending',   'date' => '2025-06-01'],
            ['ticket' => 'TK-003', 'passenger' => 'Jose Reyes',     'route' => 'Cavite - Baguio',  'departure' => '10:00 AM', 'seat' => '15', 'status' => 'Confirmed', 'date' => '2025-06-01'],
            ['ticket' => 'TK-004', 'passenger' => 'Ana Lopez',      'route' => 'Manila - Baguio',  'departure' => '11:00 AM', 'seat' => '05', 'status' => 'Cancelled', 'date' => '2025-06-01'],
            ['ticket' => 'TK-005', 'passenger' => 'Pedro Garcia',   'route' => 'Cavite - Baguio',  'departure' => '12:00 PM', 'seat' => '20', 'status' => 'Confirmed', 'date' => '2025-06-01'],
            ['ticket' => 'TK-006', 'passenger' => 'Liza Mendoza',   'route' => 'Manila - Dagupan', 'departure' => '01:00 PM', 'seat' => '03', 'status' => 'Confirmed', 'date' => '2025-06-01'],
        ];

        return view('pages.passengers.history', [
            'history'  => $history,
            'routes'   => collect($history)->pluck('route')->unique(),
            'statuses' => ['Confirmed', 'Pending', 'Cancelled'],
        ]);
    }

        public function complaints()
    {
        $complaints = [
            ['no' => 'CP-001', 'passenger' => 'Juan Dela Cruz', 'subject' => 'Delay in departure', 'date' => '2025-06-01', 'status' => 'Open'],
            ['no' => 'CP-002', 'passenger' => 'Maria Santos',   'subject' => 'Unclean bus',        'date' => '2025-06-01', 'status' => 'Resolved'],
            ['no' => 'CP-003', 'passenger' => 'Jose Reyes',     'subject' => 'Rude staff',         'date' => '2025-06-02', 'status' => 'Pending'],
            ['no' => 'CP-004', 'passenger' => 'Ana Lopez',      'subject' => 'Overcharging',       'date' => '2025-06-02', 'status' => 'Open'],
            ['no' => 'CP-005', 'passenger' => 'Pedro Garcia',   'subject' => 'Overcrowding',       'date' => '2025-06-03', 'status' => 'Resolved'],
            ['no' => 'CP-006', 'passenger' => 'Liza Mendoza',   'subject' => 'Missing baggage',    'date' => '2025-06-03', 'status' => 'Resolved'],
        ];

        // Include complaints submitted through the New Complaint form
        $complaints = array_merge($complaints, session('new_complaints', []));

        return view('pages.passengers.complaints', ['complaints' => $complaints, 'statuses' => ['Open', 'Pending', 'Resolved']]);
    }

    // Display New Complaint Form
    public function createComplaint()
    {
        $passengers = [
            ['name' => 'Juan Dela Cruz', 'contact' => '09123456789'],
            ['name' => 'Maria Santos',   'contact' => '09123456788'],
            ['name' => 'Jose Reyes',     'contact' => '09123456787'],
            ['name' => 'Ana Lopez',      'contact' => '09123456786'],
            ['name' => 'Pedro Garcia',   'contact' => '09123456785'],
            ['name' => 'Liza Mendoza',   'contact' => '09123456784'],
        ];

        // Include passengers added through the Add Passenger form
        foreach (session('new_passengers', []) as $p) {
            $passengers[] = ['name' => $p['name'], 'contact' => $p['contact']];
        }

        $nextNo = 'CP-' . str_pad(count(session('new_complaints', [])) + 7, 3, '0', STR_PAD_LEFT);

        return view('pages.passengers.new-complaint', [
            'passengers' => $passengers,
            'subjects'   => ['Delay in departure', 'Unclean bus', 'Rude staff', 'Overcharging', 'Overcrowding', 'Missing baggage', 'Other'],
            'routes'     => ['Manila - Baguio', 'Manila - Cebu', 'Cavite - Baguio', 'Manila - Dagupan'],
            'priorities' => ['Low', 'Medium', 'High'],
            'statuses'   => ['Open', 'Pending', 'Resolved'],
            'nextNo'     => $nextNo,
        ]);
    }

    // Save New Complaint
    public function storeComplaint(Request $request)
    {
        $validated = $request->validate([
            'passenger'   => 'required|string|max:255',
            'contact'     => 'required|string|max:30',
            'subject'     => 'required|string|max:255',
            'date_filed'  => 'required|date|before_or_equal:today',
            'route'       => 'nullable|string|max:255',
            'priority'    => 'required|in:Low,Medium,High',
            'status'      => 'required|in:Open,Pending,Resolved',
            'description' => 'required|string|max:1000',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attachment = $request->hasFile('attachment')
            ? $request->file('attachment')->store('complaints', 'public')
            : null;

        $newComplaints = session('new_complaints', []);

        $newComplaints[] = [
            'no'          => 'CP-' . str_pad(count($newComplaints) + 7, 3, '0', STR_PAD_LEFT),
            'passenger'   => $validated['passenger'],
            'subject'     => $validated['subject'],
            'date'        => $validated['date_filed'],
            'status'      => $validated['status'],
            'contact'     => $validated['contact'],
            'route'       => $validated['route'] ?? null,
            'priority'    => $validated['priority'],
            'description' => $validated['description'],
            'attachment'  => $attachment,
        ];

        session(['new_complaints' => $newComplaints]);

        return redirect()
            ->route('passengers.complaints')
            ->with('success', 'Complaint submitted successfully!');
    }

        public function lostFound()
    {
        $items = [
            ['ref' => 'LF-001', 'item' => 'Black Backpack', 'passenger' => 'Juan Dela Cruz', 'date' => '2025-06-01', 'status' => 'Found'],
            ['ref' => 'LF-002', 'item' => 'Wallet',         'passenger' => 'Maria Santos',   'date' => '2025-06-01', 'status' => 'Found'],
            ['ref' => 'LF-003', 'item' => 'Umbrella',       'passenger' => 'Jose Reyes',     'date' => '2025-06-02', 'status' => 'Pending'],
            ['ref' => 'LF-004', 'item' => 'Mobile Phone',   'passenger' => 'Ana Lopez',      'date' => '2025-06-02', 'status' => 'Found'],
            ['ref' => 'LF-005', 'item' => 'Jacket',         'passenger' => 'Pedro Garcia',   'date' => '2025-06-03', 'status' => 'Found'],
            ['ref' => 'LF-006', 'item' => 'Handbag',        'passenger' => 'Liza Mendoza',   'date' => '2025-06-03', 'status' => 'Found'],
        ];

        // Include items submitted through the Add Lost & Found Item form
        $items = array_merge($items, session('new_lost_found', []));

        return view('pages.passengers.lost-found', ['items' => $items, 'statuses' => ['Found', 'Pending', 'Claimed']]);
    }

    // Display Add Lost & Found Item Form
    public function createLostFound()
    {
        $passengers = [
            ['name' => 'Juan Dela Cruz', 'contact' => '09123456789'],
            ['name' => 'Maria Santos',   'contact' => '09123456788'],
            ['name' => 'Jose Reyes',     'contact' => '09123456787'],
            ['name' => 'Ana Lopez',      'contact' => '09123456786'],
            ['name' => 'Pedro Garcia',   'contact' => '09123456785'],
            ['name' => 'Liza Mendoza',   'contact' => '09123456784'],
        ];

        // Include passengers added through the Add Passenger form
        foreach (session('new_passengers', []) as $p) {
            $passengers[] = ['name' => $p['name'], 'contact' => $p['contact']];
        }

        $nextRef = 'LF-' . str_pad(count(session('new_lost_found', [])) + 7, 3, '0', STR_PAD_LEFT);

        return view('pages.passengers.new-lost-found', [
            'passengers' => $passengers,
            'categories' => ['Bag / Luggage', 'Wallet / Purse', 'Mobile Phone', 'Clothing', 'Umbrella', 'Documents / ID', 'Electronics', 'Other'],
            'statuses'   => ['Found', 'Pending', 'Claimed'],
            'nextRef'    => $nextRef,
        ]);
    }

    // Save Lost & Found Item
    public function storeLostFound(Request $request)
    {
        $validated = $request->validate([
            'item'           => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'passenger'      => 'nullable|string|max:255',
            'contact'        => 'nullable|string|max:30',
            'date_reported'  => 'required|date|before_or_equal:today',
            'location'       => 'required|string|max:255',
            'status'         => 'required|in:Found,Pending,Claimed',
            'description'    => 'nullable|string|max:1000',
            'finder_name'    => 'nullable|string|max:255',
            'finder_contact' => 'nullable|string|max:30',
            'notes'          => 'nullable|string|max:500',
        ]);

        $newItems = session('new_lost_found', []);

        $newItems[] = [
            'ref'            => 'LF-' . str_pad(count($newItems) + 7, 3, '0', STR_PAD_LEFT),
            'item'           => $validated['item'],
            'passenger'      => $validated['passenger'] ?: '-',
            'date'           => $validated['date_reported'],
            'status'         => $validated['status'],
            'category'       => $validated['category'],
            'contact'        => $validated['contact'] ?? null,
            'location'       => $validated['location'],
            'description'    => $validated['description'] ?? null,
            'finder_name'    => $validated['finder_name'] ?? null,
            'finder_contact' => $validated['finder_contact'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ];

        session(['new_lost_found' => $newItems]);

        return redirect()
            ->route('passengers.lost-found')
            ->with('success', 'Item saved successfully!');
    }
}