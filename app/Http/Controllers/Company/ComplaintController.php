<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /** Same filter as the admin page: only complaints that belong to a user. */
    private function query()
    {
        return Complaint::whereNotNull('user_id');
    }

    public function index(Request $request)
    {
        $filter = in_array($request->query('status'), ['open', 'pending', 'resolved', 'all'], true)
            ? $request->query('status')
            : 'all';

        $all = $this->query()->latest()->get();

        $counts = [
            'all'      => $all->count(),
            'open'     => $all->filter(fn ($c) => strtolower($c->status) === 'open')->count(),
            'pending'  => $all->filter(fn ($c) => strtolower($c->status) === 'pending')->count(),
            'resolved' => $all->filter(fn ($c) => strtolower($c->status) === 'resolved')->count(),
        ];

        $list = $filter === 'all'
            ? $all
            : $all->filter(fn ($c) => strtolower($c->status) === $filter);

        return view('company.complaints', [
            'list'   => $list->values(),
            'filter' => $filter,
            'counts' => $counts,
        ]);
    }

    public function resolve($id)
    {
        $complaint = $this->query()->findOrFail($id);
        $complaint->update(['status' => 'resolved']);

        return back()->with('success', "Complaint {$complaint->complaint_no} marked as resolved.");
    }
}