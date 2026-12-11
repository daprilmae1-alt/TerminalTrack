<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private function onlineIds(): array
    {
        return DB::table('sessions')->whereNotNull('user_id')
            ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime', 120))->timestamp)
            ->pluck('user_id')->all();
    }

    private function userRow(User $u, array $online): array
    {
        return [
            'id'         => $u->id,
            'name'       => $u->name,
            'email'      => $u->email,
            'contact'    => $u->phone ?? '',
            'username'   => $u->username ?? '',
            'position'   => ucfirst($u->role ?? 'user'),
            'status'     => in_array($u->id, $online) ? 'Active' : 'Inactive',
            'address'    => $u->address ?? '',
            'created_at' => (string) $u->created_at,
            'updated_at' => (string) $u->updated_at,
        ];
    }

    public function index()
    {
        $online = $this->onlineIds();
        // Registered companies and users only (admins are left out)
        $users = User::orderBy('name')->get()
            ->reject(fn ($u) => strtolower((string) $u->role) === 'admin')
            ->map(function ($u) use ($online) {
                $row     = $this->userRow($u, $online);
                $company = optional($u->company)->name;
                if ($company) $row['name'] = $company . ' (' . $u->name . ')';
                return $row;
            })->values()->all();

        return view('pages.users.index', compact('users'));
    }

    public function create()
    {
        return view('pages.users.create', [
            'positions' => ['conductor' => 'Conductor', 'admin' => 'Admin', 'user' => 'User'],
            'statuses'  => ['active' => 'Active', 'inactive' => 'Inactive'],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'contact'  => 'required|string|max:20',
            'username' => 'required|string|max:50',
            'position' => 'required|in:conductor,admin,user',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'status'   => 'required|in:active,inactive',
            'address'  => 'nullable|string|max:500',
        ]);

        return redirect()->route('users.index')->with('error', 'Saving new users is not connected yet.');
    }

    public function roles()
    {
        $modules = ['Dashboard', 'Schedule', 'Routes', 'Vehicles', 'Tickets', 'Passengers', 'Finance', 'Announcements', 'Reports', 'User Management'];
        $roles = [
            'Administrator' => $modules,
            'Dispatcher'    => ['Dashboard', 'Schedule', 'Routes', 'Vehicles', 'Tickets', 'Passengers', 'Announcements'],
            'Cashier'       => ['Dashboard', 'Tickets', 'Finance', 'Reports'],
            'Conductor'     => ['Dashboard', 'Tickets', 'Passengers'],
        ];

        return view('pages.users.roles', compact('modules', 'roles'));
    }

    public function show($id)
    {
        return view('pages.users.show', ['user' => $this->userRow(User::findOrFail($id), $this->onlineIds())]);
    }

    public function edit($id)
    {
        return view('pages.users.edit', [
            'user'      => $this->userRow(User::findOrFail($id), $this->onlineIds()),
            'positions' => ['Conductor', 'Admin', 'User'],
            'statuses'  => ['Active', 'Inactive'],
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->forceFill($data)->save();

        return redirect()->route('users.show', $id)->with('success', 'Name and email updated.');
    }
}