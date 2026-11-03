<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Google sign-in failed. Please try again.']);
        }

        $user = User::where('google_id', $google->getId())
            ->orWhere('email', $google->getEmail())
            ->first();

        if ($user) {
            $user->update(['google_id' => $google->getId()]);
        } else {
            $user = User::create([
                'name'      => $google->getName() ?: $google->getEmail(),
                'username'  => Str::slug(Str::before($google->getEmail(), '@')) . random_int(100, 999),
                'email'     => $google->getEmail(),
                'google_id' => $google->getId(),
                'password'  => Hash::make(Str::random(32)),
                'role'      => 'user',
            ]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}
