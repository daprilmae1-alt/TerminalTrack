<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $u = $request->user();
        $by = $u->bookings()->get()->countBy('status');

        return view('user.profile', [
            'u' => $u, 'total' => $u->bookings()->count(),
            'completed' => $by['Completed'] ?? 0, 'pending' => $by['Pending'] ?? 0,
        ]);
    }

    public function update(Request $request)
    {
        $u = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($u->id)],
            'phone' => 'nullable|string|max:30',
            'gender' => 'nullable|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date|before:today',
        ]);
        $u->update($data);

        return back()->with('ok', 'Profile updated.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $request->user()->update(['password' => $data['password']]);

        return back()->with('ok', 'Password changed.');
    }
}
