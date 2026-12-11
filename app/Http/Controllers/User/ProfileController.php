<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user    = auth()->user();

        $stats = [
            'total'     => $user->tickets()->count(),
            'completed' => $user->tickets()->whereIn('status', ['boarded', 'completed'])->count(),
            'pending'   => $user->tickets()->whereIn('status', ['confirmed', 'pending'])->count(),
        ];

        $activity = $user->tickets()->latest('issued_at')->limit(3)->get();

        return view('user.profile', compact('user', 'stats', 'activity'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'      => ['nullable', 'string', 'max:30'],
            'gender'     => ['nullable', 'in:Male,Female,Other'],
            'birth_date' => ['nullable', 'date', 'before:today'],
        ]);

        $user->update($data);

        return redirect()->route('user.profile')->with('success', 'Profile updated.');
    }
}
