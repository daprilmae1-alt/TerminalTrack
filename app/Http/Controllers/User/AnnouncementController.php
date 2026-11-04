<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $items = Announcement::when($q, fn ($x) => $x->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('body', 'like', "%$q%")))
            ->orderByDesc('published_at')->get();

        return view('user.announcements', compact('items', 'q'));
    }
}
