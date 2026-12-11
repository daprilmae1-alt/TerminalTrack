<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TicketController extends Controller
{
    private const VOID = ['cancelled', 'canceled', 'refunded'];

    private function parseDate($value): ?Carbon
    {
        $value = trim((string) $value);
        if ($value === '') return null;
        try { return Carbon::parse($value); } catch (\Throwable $e) { return null; }
    }

    private function clock($time): string
    {
        return $time ? Carbon::parse($time)->format('h:i A') : '—';
    }

    private function destinationOf(?string $route): string
    {
        $parts = preg_split('/\s+[–-]\s+/u', (string) $route);
        return trim((string) end($parts)) ?: '-';
    }

    private function methodLabel(Ticket $t): string
    {
        return $t->pay_method === 'gcash' ? 'GCash' : 'Cash';
    }

    private function saveExisting(Ticket $ticket, array $values): void
    {
        $values = array_intersect_key($values, array_flip(Schema::getColumnListing('tickets')));
        $ticket->forceFill($values)->save();
    }

    private function ticketRow(Ticket $t): array
    {
        $trip = $t->trip;

        return [
            'pk'             => $t->id,
            'id'             => $t->ticket_no,
            'passenger'      => $t->passenger_name,
            'route'          => $t->route,
            'departure'      => $trip ? $this->clock($trip->departure_time) : '—',
            'seat'           => $t->seat_no ?: '-',
            'status'         => Fmt::label($t->status),
            'contact_number' => optional($t->user)->phone ?: '-',
            'email'          => optional($t->user)->email,
            'passenger_type' => '-',
            'destination'    => $this->destinationOf($t->route),
            'departure_date' => $trip && $trip->trip_date
                                  ? $trip->trip_date->format('Y-m-d')
                                  : optional($t->issued_at)->format('Y-m-d'),
            'payment_method' => $this->methodLabel($t),
            'discount'       => 0,
        ];
    }

    // ---------- Bookings ----------
    private function sessionBookings(): array
    {
        $rows = [];
        foreach (session('new_bookings', []) as $i => $b) {
            $rows[] = ['pk' => 's' . $i] + $b;
        }
        return $rows;
    }

    private function bookingsData(Request $request): array
    {
        $q     = trim((string) $request->query('q', ''));
        $route = trim((string) $request->query('route', ''));
        $day   = $this->parseDate($request->query('date'));

        $db = Ticket::with(['trip', 'user'])
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('passenger_name', 'like', "%{$q}%")
                ->orWhere('ticket_no', 'like', "%{$q}%")))
            ->when($route !== '', fn ($x) => $x->where('route', $route))
            ->when($day, fn ($x) => $x->where(fn ($w) => $w
                ->whereHas('trip', fn ($t) => $t->whereDate('trip_date', $day))
                ->orWhere(fn ($o) => $o->whereNull('trip_id')->whereDate('issued_at', $day))))
            ->when(! $day, fn ($x) => $x->whereDate('issued_at', today()))
            ->latest('issued_at')->limit(500)->get()
            ->map(fn ($t) => $this->ticketRow($t))->all();

        $local = array_filter($this->sessionBookings(), fn ($b) =>
            ($q === '' || stripos($b['passenger'] . ' ' . $b['id'], $q) !== false)
            && ($route === '' || $b['route'] === $route)
            && ($b['departure_date'] ?? null) === ($day ?? today())->format('Y-m-d'));

        return array_merge($db, array_values($local));
    }

    public function bookings(Request $request)
    {
        return view('pages.tickets.bookings', [
            'bookings' => $this->bookingsData($request),
            'routes'   => Ticket::query()->distinct()->pluck('route')
                              ->merge(collect(session('new_bookings', []))->pluck('route'))
                              ->filter()->unique()->values(),
        ]);
    }

    private function routeFares(): array
    {
        return \App\Models\Trip::latest('trip_date')->get()->unique('route')
            ->mapWithKeys(fn ($x) => [$x->route => (float) $x->fare])->all();
    }

    public function showBooking($id)
    {
        if (preg_match('/^s(\d+)$/', (string) $id, $m)) {
            $booking = session('new_bookings', [])[(int) $m[1]] ?? null;
            abort_unless($booking, 404);

            $fare = $this->routeFares()[$booking['route']] ?? null;
            if ($fare !== null) {
                $fare -= $fare * ($booking['discount'] ?? 0) / 100;
            }

            return view('pages.tickets.view-booking', ['booking' => $booking, 'fare' => $fare]);
        }

        $ticket = Ticket::with(['trip', 'user'])->findOrFail($id);

        return view('pages.tickets.view-booking', [
            'booking' => $this->ticketRow($ticket),
            'fare'    => (float) $ticket->amount,
        ]);
    }

    public function createBooking()
    {
        $routes = $this->routeFares();

        return view('pages.tickets.new-booking', [
            'routes'       => $routes,
            'destinations' => collect(array_keys($routes))->map(fn ($r) => $this->destinationOf($r))->unique()->values()->all(),
        ]);
    }

    public function storeBooking(Request $request)
    {
        $v = $request->validate([
            'passenger_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:30',
            'email'          => 'nullable|email|max:255',
            'passenger_type' => 'required|string|max:50',
            'route'          => 'required|string|max:255',
            'destination'    => 'required|string|max:255',
            'departure_date' => 'required|date|after_or_equal:today',
            'departure_time' => 'required',
            'seat_number'    => 'nullable|string|max:8',
            'payment_method' => 'required|string|max:50',
            'discount'       => 'nullable|numeric|min:0|max:100',
        ]);

        $trip = \App\Models\Trip::where('route', $v['route'])
            ->whereDate('trip_date', $v['departure_date'])
            ->whereTime('departure_time', Carbon::parse($v['departure_time'])->format('H:i:s'))
            ->first();

        if (! $trip) {
            return back()->withInput()->withErrors(['departure_time' => 'No company trip on that route, date and time.']);
        }

        (new Ticket)->forceFill([
            'ticket_no'      => 'TBK-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'user_id'        => empty($v['email']) ? null : \App\Models\User::where('email', $v['email'])->value('id'),
            'trip_id'        => $trip->id,
            'passenger_name' => $v['passenger_name'],
            'route'          => $v['route'],
            'seat_no'        => $v['seat_number'] ?? null,
            'amount'         => (float) $trip->fare * (1 - ($v['discount'] ?? 0) / 100),
            'payment_method' => str_contains(strtolower($v['payment_method']), 'gcash') ? 'GCash' : 'Cash',
            'status'         => 'confirmed',
            'issued_at'      => now(),
        ])->save();

        return redirect()->route('tickets.bookings')->with('success', 'New booking created successfully!');
    }

    // ---------- Refunds (cancelled today) ----------
    private function refundsData(): array
    {
        return Ticket::whereIn('status', self::VOID)
            ->latest('updated_at')->get()
            ->map(fn ($t) => [
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'route'     => $t->route,
                'date'      => ($t->cancelled_at ?? $t->updated_at)->format('Y-m-d'),
                'amount'    => (float) $t->amount,
                // Pending until the bus company confirms the refund
                'status'    => strtolower($t->status) === 'refunded' ? 'Refunded' : 'Pending',
            ])->all();
    }

    public function refunds()
    {
        return view('pages.tickets.refunds', [
            'refunds'  => $this->refundsData(),
            'statuses' => ['Pending', 'Refunded'],
        ]);
    }

    public function showRefund($id)
    {
        $refund = $this->refundsData()[(int) $id - 1] ?? null;
        abort_unless($refund, 404);

        return view('pages.tickets.view-refund', [
            'refund'  => $refund,
            'fare'    => $refund['amount'],
            'percent' => $refund['amount'] > 0 ? 100 : 0,
            'refId'   => (int) $id,
        ]);
    }

    public function createRefund()
    {
        $tickets = Ticket::where('status', '!=', 'refunded')
            ->latest('issued_at')->limit(200)->get()
            ->map(fn ($t) => [
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'route'     => $t->route,
                'fare'      => (float) $t->amount,
            ])->all();

        return view('pages.tickets.process-refund', compact('tickets'));
    }

    public function storeRefund(Request $request)
    {
        $v = $request->validate([
            'ticket'         => 'required|string|exists:tickets,ticket_no',
            'passenger'      => 'required|string|max:255',
            'route'          => 'required|string|max:255',
            'date'           => 'required|date',
            'refund_percent' => 'required|numeric|min:0|max:100',
            'amount'         => 'required|numeric|min:0',
            'status'         => 'required|in:Pending,Refunded',
            'reason'         => 'required|string|max:500',
        ]);

        $ticket = Ticket::where('ticket_no', $v['ticket'])->firstOrFail();
        $this->saveExisting($ticket, ['status' => $v['status'] === 'Refunded' ? 'refunded' : 'cancelled']);

        return redirect()->route('tickets.refunds')->with('success', 'Refund processed successfully!');
    }

    // ---------- Manifest ----------
    private function manifestData(Request $request): array
    {
        $q     = trim((string) $request->query('q', ''));
        $route = trim((string) $request->query('route', ''));
        $day   = $this->parseDate($request->query('date'));

        return Ticket::with('trip')
            ->whereNotIn('status', self::VOID)
            ->whereHas('trip', fn ($t) => $day
                ? $t->whereDate('trip_date', $day)
                : $t->whereDate('trip_date', '>=', today()))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('passenger_name', 'like', "%{$q}%")
                ->orWhere('ticket_no', 'like', "%{$q}%")))
            ->when($route !== '', fn ($x) => $x->where('route', $route))
            ->orderBy('trip_id')->orderBy('seat_no')->get()
            ->map(fn ($t) => [
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'route'     => $t->route,
                'departure' => $this->clock(optional($t->trip)->departure_time),
                'seat'      => $t->seat_no ?: '-',
                'status'    => ($t->status === 'boarded' || $t->boarded_at) ? 'Boarded' : 'Pending',
                '_trip'     => $t->trip,
            ])->all();
    }

    public function manifest(Request $request)
    {
        return view('pages.tickets.manifest', [
            'manifest' => $this->manifestData($request),
            'routes'   => Ticket::query()->whereNotIn('status', self::VOID)->distinct()->pluck('route')->filter()->values(),
        ]);
    }

    public function printManifest(Request $request)
    {
        $manifest = $this->manifestData($request);
        $first    = $manifest[0]['_trip'] ?? null;

        return view('pages.tickets.print-manifest', [
            'manifest'  => $manifest,
            'trip'      => [
                'ticket' => $manifest[0]['ticket'] ?? '-',
                'route'  => $manifest[0]['route'] ?? '-',
                'date'   => $first && $first->trip_date ? $first->trip_date->format('M d, Y') : now()->format('M d, Y'),
                'time'   => $manifest[0]['departure'] ?? '-',
                'bus'    => optional(optional($first)->vehicle)->plate_no ?: '-',
            ],
            'generated' => now(),
        ]);
    }

    // ---------- Payments (today, Cash and GCash) ----------
    public function payments(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $method = trim((string) $request->query('method', ''));
        $status = trim((string) $request->query('status', ''));

        $rows = Ticket::whereNotIn('status', self::VOID)
            ->whereDate('issued_at', today())
            ->latest('issued_at')->limit(500)->get()
            ->map(fn ($t) => [
                'id'        => 'PY-' . str_pad($t->id, 4, '0', STR_PAD_LEFT),
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'method'    => $this->methodLabel($t),
                'amount'    => (float) $t->amount,
                'status'    => $t->is_paid ? 'Completed' : 'Pending',
                'date'      => optional($t->issued_at)->format('Y-m-d'),
            ])->all();

        $payments = array_values(array_filter($rows, fn ($p) =>
            ($q === '' || stripos($p['passenger'] . ' ' . $p['ticket'], $q) !== false)
            && ($method === '' || $p['method'] === $method)
            && ($status === '' || $p['status'] === $status)));

        return view('pages.tickets.payments', [
            'payments' => $payments,
            'methods'  => ['Cash', 'GCash'],
            'statuses' => ['Completed', 'Pending'],
        ]);
    }

    public function createPayment()
    {
        $unpaid = Ticket::whereNotIn('status', self::VOID)
            ->latest('issued_at')->limit(500)->get()
            ->reject(fn ($t) => $t->is_paid);

        return view('pages.tickets.new-payment', [
            'tickets' => $unpaid->map(fn ($t) => [
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'fare'      => (float) $t->amount,
            ])->values()->all(),
            'methods' => ['Cash', 'GCash'],
            'nextId'  => 'Auto',
        ]);
    }

    public function storePayment(Request $request)
    {
        $v = $request->validate([
            'ticket'    => 'required|string|exists:tickets,ticket_no',
            'passenger' => 'required|string|max:255',
            'date'      => 'required|date',
            'method'    => 'required|in:Cash,GCash',
            'amount'    => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:100',
            'status'    => 'required|in:Pending,Completed',
            'notes'     => 'nullable|string|max:500',
        ]);

        $paid = $v['status'] === 'Completed';

        $this->saveExisting(Ticket::where('ticket_no', $v['ticket'])->firstOrFail(), [
            'payment_method' => strtolower($v['method']),
            'payment_status' => $paid ? 'paid' : 'pending',
            'paid_at'        => $paid ? Carbon::parse($v['date']) : null,
        ]);

        return redirect()->route('tickets.payments')->with('success', 'Payment saved successfully!');
    }
}