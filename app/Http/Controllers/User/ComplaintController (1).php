<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public const CATEGORIES = ['Schedule', 'Service', 'Booking', 'Facility'];

    public function index(Request $request)
    {
        $items = $request->user()->complaints()->latest()->get();

        return view('user.complaints', [
            'items' => $items, 'categories' => self::CATEGORIES,
            'by' => $items->countBy('status'), 'byCat' => $items->countBy('category')->all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:120',
            'category' => 'required|in:' . implode(',', self::CATEGORIES),
            'details' => 'nullable|string|max:2000',
        ]);
        $c = $request->user()->complaints()->create($data);
        $c->update(['code' => 'CMP-' . str_pad($c->id, 4, '0', STR_PAD_LEFT)]);

        return back()->with('ok', "Complaint {$c->code} submitted.");
    }

    public function resolve(Request $request, Complaint $complaint)
    {
        abort_unless($complaint->user_id === $request->user()->id, 403);
        $complaint->update(['status' => 'Resolved']);

        return back()->with('ok', "{$complaint->code} marked as resolved.");
    }
}
