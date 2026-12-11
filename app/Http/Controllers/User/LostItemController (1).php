<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\LostItem;
use Illuminate\Http\Request;

class LostItemController extends Controller
{
    public const CATEGORIES = ['Bags', 'Electronics', 'Personal Items', 'Documents', 'Others'];

    public function index()
    {
        $items = LostItem::latest()->take(15)->get();

        return view('user.lost', [
            'items' => $items, 'categories' => self::CATEGORIES,
            'by' => LostItem::all()->countBy('status'),
            'byCat' => LostItem::all()->countBy('category')->all(),
            'total' => LostItem::count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name' => 'required|string|max:100',
            'category' => 'required|in:' . implode(',', self::CATEGORIES),
            'location' => 'required|string|max:100',
        ]);
        $request->user()->lostItems()->create($data + ['status' => 'Pending']);

        return back()->with('ok', 'Lost item report submitted.');
    }

    public function claim(LostItem $lostItem)
    {
        abort_unless($lostItem->status === 'Found', 422, 'Only found items can be claimed.');
        $lostItem->update(['status' => 'Claimed']);

        return back()->with('ok', "{$lostItem->item_name} claimed. Please bring a valid ID to the admin office.");
    }
}
