<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    private const CANCELLED = ['cancelled', 'canceled'];

    /**
     * Refunds of this company's vehicles.
     * Only GCash bookings need a refund. Cash cancellations are not listed.
     */
    private function query()
    {
        $uid = auth()->id();

        return Ticket::query()
            ->with(['trip.vehicle', 'user'])
            ->whereHas('trip.vehicle', fn ($v) => $v->where('user_id', $uid))
            ->where(function ($q) {
                $q->where('status', 'refunded')
                  ->orWhere(fn ($q) => $q->whereIn('status', ['cancelled', 'canceled'])
                                          ->where('payment_method', 'GCash'));
            });
    }

    public function index(Request $request)
    {
        $filter = in_array($request->query('status'), ['pending', 'refunded', 'all'], true)
            ? $request->query('status')
            : 'pending';

        $all      = $this->query()->orderByDesc('updated_at')->get();
        $pending  = $all->filter(fn ($t) => in_array($t->status, self::CANCELLED, true));
        $refunded = $all->filter(fn ($t) => $t->status === 'refunded');

        $counts   = ['pending' => $pending->count(), 'refunded' => $refunded->count(), 'all' => $all->count()];
        $owed     = (float) $pending->sum->price;
        $paidBack = (float) $refunded->sum->price;

        $list = match ($filter) {
            'refunded' => $refunded,
            'pending'  => $pending,
            default    => $all,
        };

        return view('company.refunds', [
            'list'     => $list->values(),
            'filter'   => $filter,
            'counts'   => $counts,
            'owed'     => $owed,
            'paidBack' => $paidBack,
        ]);
    }

    // Refund page: passenger's GCash details + upload proof
    public function show($id)
    {
        $ticket = $this->query()->findOrFail($id);

        return view('company.refund-show', compact('ticket'));
    }

    public function confirm(Request $request, $id)
    {
        $ticket = $this->query()->findOrFail($id);

        if (! in_array($ticket->status, self::CANCELLED, true)) {
            return back()->with('error', 'This booking is not waiting for a refund.');
        }

        $data = $request->validate([
            'refund_reference' => ['required', 'regex:/^\d{10,16}$/'],
            'refund_proof'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'refund_reference.regex'   => 'The GCash reference number should be 10–16 digits.',
            'refund_proof.required'    => 'Upload a screenshot of the GCash transfer as proof.',
            'refund_proof.image'       => 'The proof must be an image (JPG, PNG or WEBP).',
            'refund_proof.max'         => 'The screenshot must be 2 MB or smaller.',
        ]);

        $path = $request->file('refund_proof')->store('refund-proofs', 'public');

        $ticket->forceFill([
            'status'           => 'refunded',
            'refunded_at'      => now(),
            'refund_reference' => $data['refund_reference'],
            'refund_proof'     => $path,
        ])->save();

        $name = $ticket->user?->name ?? $ticket->passenger_name ?? 'Passenger';

        return redirect()->route('company.refunds.index', ['status' => 'refunded'])
            ->with('success', "Refund for {$name} ({$ticket->ticket_no}) was sent and confirmed.");
    }
}