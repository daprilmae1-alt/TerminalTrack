<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\SalesRecord;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SalesController extends Controller
{
    private const VOID_STATUSES = ['cancelled', 'canceled', 'refunded', 'rejected'];

    /** Filter tabs on the Online Booking List */
    private const PERIODS = [
        'all'     => 'All',
        'daily'   => 'Daily',
        'weekly'  => 'Weekly',
        'monthly' => 'Monthly',
        'yearly'  => 'Yearly',
    ];

    /** Passenger bookings (tickets) on this company's vehicles. */
    private function ticketQuery()
    {
        $uid = auth()->id();

        $q = Ticket::query()
            ->with(['trip.vehicle', 'user'])
            ->whereHas('trip.vehicle', fn ($v) => $v->where('user_id', $uid));

        if (Schema::hasColumn('tickets', 'status')) {
            $q->where(fn ($w) => $w->whereNull('status')->orWhereNotIn('status', self::VOID_STATUSES));
        }

        return $q;
    }

    /** Totals for a set of bookings. */
    private function summarize($tix): array
    {
        return [
            'sales'   => (float) $tix->sum->price,
            'tickets' => $tix->count(),
            'paid'    => (float) $tix->filter->is_paid->sum->price,
            'unpaid'  => (float) $tix->reject->is_paid->sum->price,
        ];
    }

    // ---------- Online Booking List (company.sales.index) ----------
    public function index(Request $request)
    {
        $periods = self::PERIODS;
        $period  = (string) $request->query('period', 'all');
        if (!array_key_exists($period, $periods)) {
            $period = 'all';
        }

        [$start, $end, $rangeText] = match ($period) {
            'daily'   => [now()->startOfDay(),   now()->endOfDay(),   'Today, ' . now()->format('M j, Y')],
            'weekly'  => [now()->startOfWeek(),  now()->endOfWeek(),  'This week, ' . now()->startOfWeek()->format('M j') . ' – ' . now()->endOfWeek()->format('M j, Y')],
            'monthly' => [now()->startOfMonth(), now()->endOfMonth(), 'This month, ' . now()->format('F Y')],
            'yearly'  => [now()->startOfYear(),  now()->endOfYear(),  'This year, ' . now()->format('Y')],
            default   => [null, null, 'All bookings'],
        };

        // Same filter for the cards and the list, so they always match
        $query = fn () => $this->ticketQuery()->when($start, function ($q) use ($start, $end) {
            $q->where(function ($w) use ($start, $end) {
                $w->whereBetween('issued_at', [$start, $end])
                  ->orWhere(fn ($x) => $x->whereNull('issued_at')->whereBetween('created_at', [$start, $end]));
            });
        });

        $t = $this->summarize($query()->get());

        $bookings = $query()
            ->orderByDesc('id')
            ->paginate($request->boolean('all') ? 25 : 10)
            ->withQueryString();

        return view('company.sales', compact('t', 'bookings', 'period', 'periods', 'rangeText'));
    }

    // ---------- Passenger Payments: paid / unpaid (company.sales.cash) ----------
    public function cash(Request $request)
    {
        $filter = in_array($request->query('status'), ['paid', 'unpaid', 'all'], true)
            ? $request->query('status')
            : 'unpaid';

        $all    = $this->ticketQuery()->orderByDesc('id')->get();
        $paid   = $all->filter->is_paid;
        $unpaid = $all->reject->is_paid;

        $counts = [
            'unpaid' => $unpaid->count(),
            'paid'   => $paid->count(),
            'all'    => $all->count(),
        ];
        $unpaidAmount = (float) $unpaid->sum->price;
        $paidAmount   = (float) $paid->sum->price;

        $list = match ($filter) {
            'paid'   => $paid,
            'unpaid' => $unpaid,
            default  => $all,
        };
        $list = $list->values();

        return view('company.sales_cash', compact('list', 'filter', 'counts', 'unpaidAmount', 'paidAmount'));
    }

    // ---------- Mark a booking paid / unpaid (company.sales.payment) ----------
    public function payment(Request $request, $id)
    {
        $data   = $request->validate(['action' => 'required|in:paid,unpaid']);
        $ticket = $this->ticketQuery()->findOrFail($id);

        $ticket->forceFill([
            'payment_status' => $data['action'],
            'paid_at'        => $data['action'] === 'paid' ? now() : null,
            'payment_method' => $ticket->getAttribute('payment_method') ?: $ticket->pay_method,
        ])->save();

        $name = $ticket->user?->name ?? 'Passenger';

        return back()->with('success', $data['action'] === 'paid'
            ? "{$name}'s booking was marked as paid."
            : "{$name}'s booking was marked as unpaid.");
    }

    // ---------- Manual sales record (kept for the Reports page) ----------
    public function store(Request $request)
    {
        $uid  = $request->user()->id;
        $data = $request->validate([
            'recorded_at'       => 'required|date',
            'terminal_route_id' => ['nullable', Rule::exists('terminal_routes', 'id')->where('user_id', $uid)],
            'vehicle_id'        => ['nullable', Rule::exists('vehicles', 'id')->where('user_id', $uid)],
            'type'              => 'required|in:ticket_sales,fees',
            'amount'            => 'required|numeric|min:0',
            'quantity'          => 'nullable|integer|min:0',
        ]);

        SalesRecord::create(array_merge($data, [
            'user_id'  => $uid,
            'quantity' => $data['type'] === 'ticket_sales' ? (int) ($data['quantity'] ?? 0) : 0,
            'status'   => $data['type'] === 'fees' ? 'pending' : 'completed',
        ]));

        return redirect()->route('company.sales.index')->with('success', 'Record saved.');
    }
}