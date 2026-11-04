<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show(Request $request)
    {
        return view('user.settings', ['u' => $request->user()]);
    }

    public function update(Request $request)
    {
        $request->validate(['theme' => 'required|in:light,dark']);
        $u = $request->user();

        $u->update(['settings' => array_merge($u->settings ?? [], [
            'booking_updates' => $request->boolean('booking_updates'),
            'announcements' => $request->boolean('announcements'),
            'promotions' => $request->boolean('promotions'),
            'two_factor' => $request->boolean('two_factor'),
            'theme' => $request->input('theme'),
        ])]);

        return back()->with('ok', 'Settings saved.');
    }
}
