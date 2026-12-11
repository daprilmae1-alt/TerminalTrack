<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\LostItem;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Fmt;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PassengerController extends Controller
{
    private const VOID = ['cancelled', 'canceled', 'refunded'];

    /** First filled column from a list of possible names. */
    private function pick($model, array $columns, $default = null)
    {
        foreach ($columns as $c) {
            $v = $model->getAttribute($c);
            if ($v !== null && $v !== '') return $v;
        }
        return $default;
    }

    // ---------- Passengers who booked today ----------
    private function passengersData(): array
    {
        $rows = Ticket::with('user')
            ->whereDate('issued_at', today())
            ->whereNotIn('status', self::VOID)
            ->latest('issued_at')->get()
            ->groupBy('passenger_name')
            ->map(function ($group) {
                $t = $group->first();
                return [
                    'id'        => 'PS-' . str_pad($group->min('id'), 3, '0', STR_PAD_LEFT),
                    'name'      => $t->passenger_name,
                    'contact'   => optional($t->user)->phone ?: '-',
                    'email'     => optional($t->user)->email ?: '-',
                    'route'     => $t->route,
                    'last_trip' => $t->issued_at->format('Y-m-d'),
                    'status'    => 'Active',
                    'address' => null, 'gender' => null, 'birthdate' => null,
                    'emergency_name' => null, 'emergency_contact' => null,
                ];
            })->values()->all();

        return array_merge($rows, session('new_passengers', []));
    }

    public function index()
    {
        $passengers = $this->passengersData();

        return view('pages.passengers.index', [
            'passengers' => $passengers,
            'routes'     => collect($passengers)->pluck('route')->reject(fn ($r) => $r === '-')->unique(),
            'statuses'   => ['Active', 'Pending', 'Inactive'],
        ]);
    }

    public function showPassenger($id)
    {
        $passenger = collect($this->passengersData())->firstWhere('id', $id);
        abort_if(! $passenger, 404);

        return view('pages.passengers.show', ['passenger' => $passenger]);
    }

    public function create()
    {
        $routes = Ticket::query()->distinct()->pluck('route')->filter()->values()->all();

        return view('pages.passengers.create', compact('routes'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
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

        $list   = session('new_passengers', []);
        $list[] = [
            'id'                => 'PS-A' . (count($list) + 1),
            'name'              => $v['name'],
            'contact'           => $v['contact'],
            'email'             => $v['email'] ?? '-',
            'route'             => $v['route'] ?? '-',
            'last_trip'         => '-',
            'status'            => $v['status'],
            'address'           => $v['address'] ?? null,
            'gender'            => $v['gender'] ?? null,
            'birthdate'         => $v['birthdate'] ?? null,
            'emergency_name'    => $v['emergency_name'] ?? null,
            'emergency_contact' => $v['emergency_contact'] ?? null,
        ];
        session(['new_passengers' => $list]);

        return redirect()->route('passengers.index')->with('success', 'Passenger added successfully!');
    }

    // ---------- Booking history (with working filters) ----------
    private function parseDay($value): ?Carbon
    {
        $value = trim((string) $value);
        if ($value === '') return null;

        foreach (['d-m-Y', 'Y-m-d', 'm/d/Y'] as $format) {
            try {
                $d = Carbon::createFromFormat('!' . $format, $value);
                if ($d && $d->format($format) === $value) return $d;
            } catch (\Throwable $e) {}
        }
        return null;
    }

    public function history(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $route  = trim((string) $request->query('route', ''));
        $status = Fmt::key($request->query('status', ''));
        $day    = $this->parseDay($request->query('date'));

        $history = Ticket::with('trip')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('ticket_no', 'like', "%{$q}%")
                ->orWhere('passenger_name', 'like', "%{$q}%")))
            ->when($route !== '',  fn ($w) => $w->where('route', $route))
            ->when($status !== '', fn ($w) => $w->where('status', $status))
            ->when($day,           fn ($w) => $w->whereDate('issued_at', $day))
            ->latest('issued_at')->limit(300)->get()
            ->map(fn ($t) => [
                'ticket'    => $t->ticket_no,
                'passenger' => $t->passenger_name,
                'route'     => $t->route,
                'departure' => $t->trip?->departure_time ? Carbon::parse($t->trip->departure_time)->format('h:i A') : '—',
                'seat'      => $t->seat_no ?: '-',
                'status'    => Fmt::label($t->status),
                'date'      => optional($t->issued_at)->format('Y-m-d'),
            ]);

        return view('pages.passengers.history', [
            'history'  => $history->all(),
            'routes'   => Ticket::query()->distinct()->pluck('route')->filter()->values(),
            'statuses' => ['Confirmed', 'Pending', 'Cancelled'],
        ]);
    }

    // ---------- Complaints sent by users ----------
    private function complaintsData(): array
    {
        $rows = Complaint::whereNotNull('user_id')->latest('id')->get()->map(function ($c) {
            $u = $c->getAttribute('user_id') ? User::find($c->getAttribute('user_id')) : null;
            return [
                'no'          => $c->complaint_no,
                'passenger'   => $this->pick($c, ['passenger_name', 'passenger', 'name'], $u->name ?? '-'),
                'subject'     => $this->pick($c, ['subject', 'title', 'type', 'category'], '-'),
                'date'        => optional($c->created_at)->format('Y-m-d') ?? '-',
                'status'      => Fmt::label($this->pick($c, ['status'], 'open')),
                'contact'     => $this->pick($c, ['contact', 'contact_number', 'phone'], $u->phone ?? '-'),
                'route'       => $this->pick($c, ['route']),
                'priority'    => '-',
                'description' => $this->pick($c, ['description', 'message', 'details', 'complaint'], ''),
                'attachment'  => $this->pick($c, ['attachment', 'photo', 'image']),
            ];
        })->all();

        $resolved = session('resolved_complaints', []);

        return array_map(function ($c) use ($resolved) {
            if (in_array($c['no'], $resolved, true)) $c['status'] = 'Resolved';
            return $c;
        }, array_merge($rows, session('new_complaints', [])));
    }

    public function complaints()
    {
        return view('pages.passengers.complaints', [
            'complaints' => $this->complaintsData(),
            'statuses'   => ['Open', 'Pending', 'Resolved'],
        ]);
    }

    public function showComplaint($no)
    {
        $complaint = collect($this->complaintsData())->firstWhere('no', $no);
        abort_if(! $complaint, 404);

        return view('pages.passengers.complaint-show', ['complaint' => $complaint]);
    }

    public function resolveComplaint($no)
    {
        abort_if(! collect($this->complaintsData())->firstWhere('no', $no), 404);

        if (! Complaint::where('complaint_no', $no)->update(['status' => 'resolved'])) {
            session()->push('resolved_complaints', $no);
        }

        return redirect()->route('passengers.complaints')->with('success', "Complaint {$no} marked as resolved.");
    }

    public function createComplaint()
    {
        return view('pages.passengers.new-complaint', [
            'passengers' => $this->passengersData(),
            'subjects'   => ['Delay in departure', 'Unclean bus', 'Rude staff', 'Overcharging', 'Overcrowding', 'Missing baggage', 'Other'],
            'routes'     => Ticket::query()->distinct()->pluck('route')->filter()->values()->all(),
            'priorities' => ['Low', 'Medium', 'High'],
            'statuses'   => ['Open', 'Pending', 'Resolved'],
            'nextNo'     => 'CP-A' . (count(session('new_complaints', [])) + 1),
        ]);
    }

    public function storeComplaint(Request $request)
    {
        $v = $request->validate([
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

        Complaint::create([
            'user_id'        => User::where('name', $v['passenger'])->value('id') ?? auth()->id(),
            'complaint_no'   => 'CMP-' . strtoupper(\Illuminate\Support\Str::random(5)),
            'passenger_name' => $v['passenger'],
            'subject'        => $v['subject'],
            'description'    => $v['description'],
            'status'         => strtolower($v['status']),
        ]);

        return redirect()->route('passengers.complaints')->with('success', 'Complaint submitted successfully!');
    }

    // ---------- Lost & Found reported by users ----------
    private function lostFoundItems(): array
    {
        $rows = LostItem::whereNotNull('user_id')->latest('id')->get()->map(function ($i) {
            $u = $i->getAttribute('user_id') ? User::find($i->getAttribute('user_id')) : null;
            return [
                'ref'            => $i->reference_no,
                'item'           => $this->pick($i, ['item', 'item_name', 'name', 'title'], '-'),
                'passenger'      => $this->pick($i, ['passenger_name', 'passenger'], $u->name ?? '-'),
                'date'           => optional($i->created_at)->format('Y-m-d') ?? '-',
                'status'         => Fmt::label($this->pick($i, ['status'], 'pending')),
                'category'       => $this->pick($i, ['category', 'type'], '-'),
                'contact'        => $this->pick($i, ['contact', 'contact_number', 'phone'], $u->phone ?? null),
                'location'       => $this->pick($i, ['location', 'location_lost', 'place', 'route'], '-'),
                'description'    => $this->pick($i, ['description', 'details']),
                'finder_name'    => $this->pick($i, ['claimant_name', 'finder_name']),
                'finder_contact' => $this->pick($i, ['claimant_contact', 'finder_contact']),
                'notes'          => $i->claimed_at
                                        ? 'Claim submitted: ' . $i->claimed_at->format('Y-m-d h:i A')
                                        : ($i->found_on ? 'Found on: ' . Carbon::parse($i->found_on)->format('Y-m-d') : null),
            ];
        })->all();

        return array_merge($rows, session('new_lost_found', []));
    }

    public function lostFound()
    {
        return view('pages.passengers.lost-found', [
            'items'    => $this->lostFoundItems(),
            'statuses' => ['Found', 'Pending', 'Claimed'],
        ]);
    }

    public function showLostFound($ref)
    {
        $item = collect($this->lostFoundItems())->firstWhere('ref', $ref);
        abort_if(! $item, 404);

        return view('pages.passengers.lost-found-show', ['item' => $item]);
    }

    public function createLostFound()
    {
        return view('pages.passengers.new-lost-found', [
            'passengers' => $this->passengersData(),
            'categories' => ['Bag / Luggage', 'Wallet / Purse', 'Mobile Phone', 'Clothing', 'Umbrella', 'Documents / ID', 'Electronics', 'Other'],
            'statuses'   => ['Found', 'Pending', 'Claimed'],
            'nextRef'    => 'LF-A' . (count(session('new_lost_found', [])) + 1),
        ]);
    }

    public function storeLostFound(Request $request)
    {
        $v = $request->validate([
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

        LostItem::create([
            'user_id'        => User::where('name', $v['passenger'] ?? '')->value('id') ?? auth()->id(),
            'reference_no'   => 'LF-' . strtoupper(\Illuminate\Support\Str::random(5)),
            'item'           => $v['item'],
            'category'       => $v['category'],
            'location'       => $v['location'],
            'found_on'       => $v['date_reported'],
            'passenger_name' => $v['passenger'] ?? null,
            'status'         => strtolower($v['status']),
        ]);

        return redirect()->route('passengers.lost-found')->with('success', 'Item saved successfully!');
    }
}