<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use Illuminate\Http\Request;

class LostFoundController extends Controller
{
    private const STATUSES = ['pending', 'found', 'claimed'];

    /** Same filter as the admin page: only reports that belong to a user. */
    private function query()
    {
        return LostItem::with('claimer')->whereNotNull('user_id');
    }

    public function index(Request $request)
    {
        $filter = in_array($request->query('status'), [...self::STATUSES, 'all'], true)
            ? $request->query('status')
            : 'all';

        $all = $this->query()->latest()->get();

        $counts = ['all' => $all->count()];
        foreach (self::STATUSES as $s) {
            $counts[$s] = $all->filter(fn ($i) => strtolower($i->status) === $s)->count();
        }

        $list = $filter === 'all'
            ? $all
            : $all->filter(fn ($i) => strtolower($i->status) === $filter);

        return view('company.lost-found', [
            'list'     => $list->values(),
            'filter'   => $filter,
            'counts'   => $counts,
            'statuses' => self::STATUSES,
        ]);
    }

    public function status(Request $request, $id)
    {
        $item = $this->query()->findOrFail($id);

        $data = $request->validate(['status' => ['required', 'in:' . implode(',', self::STATUSES)]]);

        $item->update($data);

        return back()->with('success', "Item {$item->reference_no} marked as " . ucfirst($data['status']) . '.');
    }
}