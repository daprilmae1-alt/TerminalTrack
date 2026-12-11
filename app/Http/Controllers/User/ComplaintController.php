<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public const CATEGORIES = ['Schedule', 'Service', 'Booking', 'Facility', 'Other'];

    public function index()
    {
        $complaints = auth()->user()->complaints()->latest()->get();

        $stats = [
            'total'    => $complaints->count(),
            'progress' => $complaints->where('status', 'pending')->count(),
            'resolved' => $complaints->where('status', 'resolved')->count(),
            'overdue'  => $complaints->whereIn('status', ['open', 'pending'])->filter(fn ($c) => $c->created_at->lt(now()->subDays(7)))->count(),
        ];

        $byCategory = $complaints->groupBy(fn ($c) => $c->category ?: 'Other')->map->count();

        return view('user.complaints.index', compact('complaints', 'stats', 'byCategory'));
    }

    public function create()
    {
        return view('user.complaints.create', ['categories' => self::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject'     => ['required', 'string', 'max:150'],
            'category'    => ['required', 'in:' . implode(',', self::CATEGORIES)],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        do {
            $no = 'CMP-' . strtoupper(Str::random(5));
        } while (Complaint::where('complaint_no', $no)->exists());

        Complaint::create($data + [
            'complaint_no'   => $no,
            'user_id'        => $request->user()->id,
            'passenger_name' => $request->user()->name,
            'status'         => 'open',
        ]);

        return redirect()->route('user.complaints.index')->with('success', "Complaint {$no} submitted.");
    }
}
