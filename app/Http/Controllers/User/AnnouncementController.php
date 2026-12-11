<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $announcements = Announcement::where('status', 'active')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . $request->q . '%')
                ->orWhere('message', 'like', '%' . $request->q . '%')))
            ->orderByDesc('published_at')
            ->paginate(10)->withQueryString();
            
        return view('user.announcements', compact('announcements'));
    }
}
