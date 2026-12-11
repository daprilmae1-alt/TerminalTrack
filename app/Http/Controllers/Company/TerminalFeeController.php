<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\TerminalFee;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class TerminalFeeController extends Controller
{
    private const TYPES = ['Terminal Fee', 'Loading Fee', 'Parking Fee'];

    private function statuses(): array
    {
        return ['pending' => 'Pending', 'paid' => 'Paid'];
    }

    /**
     * Options for the Route dropdown.
     * TODO: if your Routes Management page uses a different table/model, return
     * its route names here. This reads a "routes" table (name column) when it
     * exists, plus any route already used by a saved fee.
     */
    private function routeOptions(): array
    {
        $routes = [];

        if (Schema::hasTable('routes') && Schema::hasColumn('routes', 'name')) {
            $q   = DB::table('routes');
            $cid = auth()->user()->company_id ?? null;

            if ($cid && Schema::hasColumn('routes', 'company_id')) {
                $q->where('company_id', $cid);
            }

            $routes = $q->orderBy('name')->pluck('name')->all();
        }

        $used = TerminalFee::query()->whereNotNull('route')->distinct()->pluck('route')->all();

        return array_values(array_unique(array_merge($routes, $used)));
    }

    // ---------- List (company.fees.index) ----------
    public function index()
    {
        $fees = TerminalFee::with('vehicle')
            ->orderByDesc('fee_date')
            ->limit(100)
            ->get();

        $today = TerminalFee::whereDate('fee_date', today())->get();
        $paid  = $today->where('status', 'paid');
        $pend  = $today->where('status', 'pending');

        $total     = (float) $today->sum('amount');
        $yesterday = (float) TerminalFee::whereDate('fee_date', today()->subDay())->sum('amount');

        $stats = [
            'total'         => $total,
            'change'        => $yesterday > 0 ? (int) round((($total - $yesterday) / $yesterday) * 100) : null,
            'paid'          => (float) $paid->sum('amount'),
            'paid_count'    => $paid->count(),
            'pending'       => (float) $pend->sum('amount'),
            'pending_count' => $pend->count(),
        ];

        return view('company.fees.index', compact('fees', 'stats'));
    }

    // ---------- Add form (company.fees.create) ----------
    public function create()
    {
        return view('company.fees.create', [
            'types'    => self::TYPES,
            'statuses' => $this->statuses(),
            'routes'   => $this->routeOptions(),
            'vehicles' => Vehicle::orderBy('plate_no')->get(),
        ]);
    }

    // ---------- Save (company.fees.store) ----------
    public function store(Request $request)
    {
        $data = $request->validate([
            'fee_date'   => ['required', 'date'],
            'fee_type'   => ['required', Rule::in(self::TYPES)],
            'route'      => ['required', 'string', 'max:150'],
            'vehicle_id' => ['required', 'integer'],
            'amount'     => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'status'     => ['required', Rule::in(array_keys($this->statuses()))],
            'notes'      => ['nullable', 'string', 'max:255'],
        ]);

        // findOrFail uses the company scope, so a vehicle of another company gives a 404.
        Vehicle::findOrFail($data['vehicle_id']);

        TerminalFee::create($data);

        return redirect()->route('company.fees.index')
            ->with('success', 'Terminal fee saved successfully.');
    }

    // ---------- View one (company.fees.show) ----------
    public function show($id)
    {
        $fee = TerminalFee::with('vehicle')->findOrFail($id);

        return view('company.fees.show', compact('fee'));
    }
}