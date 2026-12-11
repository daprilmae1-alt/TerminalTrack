<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    
    private const SIGNUP_ROLES = ['user', 'admin', 'conductor', 'company'];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'role'     => ['required', 'in:user,admin,conductor,company'],
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field     => $data['login'],
            'password' => $data['password'],
            'role'     => $data['role'],
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = $request->user();
            if ($user->role === 'company' && $user->company?->status === 'inactive') {
                $user->company->update(['status' => 'active']);
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['login' => 'These credentials do not match our records for the selected role.'])
            ->onlyInput('login', 'role');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name'  => ['required', 'string', 'max:60'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password'   => ['required', 'confirmed', Password::min(8)],
            'role'       => ['required', Rule::in(self::SIGNUP_ROLES)],
            'terms'      => ['accepted'],
        ], [
            'phone.regex'    => 'Enter a valid phone number.',
            'terms.accepted' => 'You must agree to the Terms and Conditions and Privacy Policy.',
        ]);

        $base = Str::slug(Str::before($data['email'], '@'), '') ?: 'user';
        $username = $base;
        for ($i = 1; User::where('username', $username)->exists(); $i++) {
            $username = $base . $i;
        }

        $user = new User();
        $user->forceFill([
            'name'     => trim($data['first_name'] . ' ' . $data['last_name']),
            'username' => $username,
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'role'     => $data['role'],
            'password' => Hash::make($data['password']),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}