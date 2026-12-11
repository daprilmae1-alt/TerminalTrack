<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LostFoundController extends Controller
{
    public const CATEGORIES = ['Bags', 'Electronics', 'Personal Items', 'Documents', 'Others'];

    public function index(Request $request)
    {
        $uid = $request->user()->id;

        // "Mine" = items I reported or claimed
        $isMine = fn ($q) => $q->where('user_id', $uid)->orWhere('claimed_by', $uid);

        $items = LostItem::where(function ($q) use ($isMine) {
                $q->where($isMine)
                  ->orWhere('status', 'found')
                  // lost reports from other passengers that nobody has claimed
                  ->orWhere(fn ($p) => $p->where('status', 'pending')->whereNull('claimed_by'));
            })
            ->when($request->query('filter') === 'found', fn ($q) => $q->where('status', 'found'))
            ->when($request->query('filter') === 'mine',  fn ($q) => $q->where($isMine))
            ->latest()->get();

        $mine = LostItem::where($isMine);

        $stats = [
            'total'     => (clone $mine)->count(),
            'found'     => LostItem::where('status', 'found')->count(),
            'pending'   => (clone $mine)->where('status', 'pending')->count(),
            'unclaimed' => LostItem::where('status', 'found')->where('created_at', '<', now()->subDays(7))->count(),
        ];

        $byCategory = $items->groupBy(fn ($i) => $i->category ?: 'Others')->map->count();

        return view('user.lost-found.index', compact('items', 'stats', 'byCategory'));
    }

    public function create()
    {
        return view('user.lost-found.create', ['categories' => self::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item'     => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:' . implode(',', self::CATEGORIES)],
            'location' => ['nullable', 'string', 'max:150'],
            'found_on' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        do {
            $ref = 'LF-' . strtoupper(Str::random(5));
        } while (LostItem::where('reference_no', $ref)->exists());

        LostItem::create($data + [
            'reference_no'   => $ref,
            'user_id'        => $request->user()->id,
            'passenger_name' => $request->user()->name,
            'status'         => 'pending', // pending = reported lost, waiting for staff to match
        ]);

        return redirect()->route('user.lost-found.index')->with('success', "Report {$ref} submitted.");
    }

    public function claimForm(LostItem $item)
    {
        abort_if($item->status !== 'found' || $item->claimant_name, 404);

        return view('user.lost-found.claim', compact('item'));
    }

    public function claim(Request $request, LostItem $item)
    {
        if ($item->status !== 'found' || $item->claimant_name) {
            return redirect()->route('user.lost-found.index')->with('success', 'This item is not available to claim.');
        }

        $data = $request->validate([
            'claimant_name'    => ['required', 'string', 'max:255'],
            'claimant_contact' => ['required', 'string', 'max:30'],
        ]);

        // user_id and passenger_name stay as the original record; the claimer goes in claimed_by
        $item->update($data + [
            'claimed_by' => $request->user()->id,
            'claimed_at' => now(),
            'status'     => 'pending',
        ]);

        return redirect()->route('user.lost-found.index')
            ->with('success', 'Claim submitted. Please bring a valid ID to the terminal office.');
    }
}