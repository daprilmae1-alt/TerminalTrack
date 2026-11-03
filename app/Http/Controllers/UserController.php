<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        // Sample data from the design – replace with User::paginate().
        $users = [
            ['name' => 'John Doe',    'email' => 'john@ttms.com',  'position' => 'Conductor', 'status' => 'Active'],
            ['name' => 'Jane Smith',  'email' => 'jane@ttms.com',  'position' => 'Conductor', 'status' => 'Inactive'],
            ['name' => 'James Smith', 'email' => 'james@ttms.com', 'position' => 'Conductor', 'status' => 'Active'],
            ['name' => 'John Doe',    'email' => 'john@ttms.com',  'position' => 'Conductor', 'status' => 'Active'],
            ['name' => 'John Doe',    'email' => 'james@ttms.com', 'position' => 'Conductor', 'status' => 'Active'],
            ['name' => 'Jane Smith',  'email' => 'jane@ttms.com',  'position' => 'Conductor', 'status' => 'Inactive'],
        ];

        return view('pages.users.index', compact('users'));
    }

        // Display Add New User page
    public function create()
    {
        return view('pages.users.create', [
            'positions' => ['conductor' => 'Conductor', 'admin' => 'Admin', 'user' => 'User'],
            'statuses'  => ['active' => 'Active', 'inactive' => 'Inactive'],
        ]);
    }

    // Save the new user
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email',
            'contact'   => 'required|string|max:20',
            'username'  => 'required|string|max:50|unique:users,username',
            'position'  => 'required|in:conductor,admin,user',
            'password'  => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'status'    => 'required|in:active,inactive',
            'address'   => 'nullable|string|max:500',
        ], [
            'position.required'  => 'Please select a position.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        // TODO: save to your database. Adjust the column names to match your users table:
        // \App\Models\User::create([
        //     'name'     => $data['name'],
        //     'email'    => $data['email'],
        //     'contact'  => $data['contact'],
        //     'username' => $data['username'],
        //     'role'     => $data['position'],
        //     'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
        //     'status'   => $data['status'],
        //     'address'  => $data['address'] ?? null,
        // ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function roles()
    {
        // Starter permission matrix for the "Roles & Permissions" page.
        $modules = ['Dashboard', 'Schedule', 'Routes', 'Vehicles', 'Tickets', 'Passengers', 'Finance', 'Announcements', 'Reports', 'User Management'];
        $roles = [
            'Administrator' => $modules,
            'Dispatcher'    => ['Dashboard', 'Schedule', 'Routes', 'Vehicles', 'Tickets', 'Passengers', 'Announcements'],
            'Cashier'       => ['Dashboard', 'Tickets', 'Finance', 'Reports'],
            'Conductor'     => ['Dashboard', 'Tickets', 'Passengers'],
        ];

        return view('pages.users.roles', compact('modules', 'roles'));
    }

        // Sample users (replace with Eloquent queries later)
    private function usersData(): array
    {
        return [
            1 => ['id' => 1, 'name' => 'John Doe',    'email' => 'john@ttms.com',  'contact' => '09171234567', 'username' => 'johndoe',  'position' => 'Conductor', 'status' => 'Active',   'address' => '', 'created_at' => '2025-05-20 10:30:45', 'updated_at' => '2025-06-01 14:20:18'],
            2 => ['id' => 2, 'name' => 'Jane Smith',  'email' => 'jane@ttms.com',  'contact' => '09181234567', 'username' => 'janesmith', 'position' => 'Conductor', 'status' => 'Inactive', 'address' => '', 'created_at' => '2025-05-21 09:15:10', 'updated_at' => '2025-06-01 11:05:42'],
            3 => ['id' => 3, 'name' => 'James Smith', 'email' => 'james@ttms.com', 'contact' => '09191234567', 'username' => 'jamessmith','position' => 'Conductor', 'status' => 'Active',   'address' => '', 'created_at' => '2025-05-22 08:45:30', 'updated_at' => '2025-06-02 09:10:05'],
            4 => ['id' => 4, 'name' => 'John Doe',    'email' => 'john@ttms.com',  'contact' => '09171234567', 'username' => 'johndoe2', 'position' => 'Conductor', 'status' => 'Active',   'address' => '', 'created_at' => '2025-05-23 13:20:00', 'updated_at' => '2025-06-02 15:30:11'],
            5 => ['id' => 5, 'name' => 'John Doe',    'email' => 'james@ttms.com', 'contact' => '09171234567', 'username' => 'johndoe3', 'position' => 'Conductor', 'status' => 'Active',   'address' => '', 'created_at' => '2025-05-24 16:40:22', 'updated_at' => '2025-06-03 10:00:00'],
            6 => ['id' => 6, 'name' => 'Jane Smith',  'email' => 'jane@ttms.com',  'contact' => '09181234567', 'username' => 'janesmith2','position' => 'Conductor', 'status' => 'Inactive', 'address' => '', 'created_at' => '2025-05-25 07:55:12', 'updated_at' => '2025-06-03 12:45:30'],
        ];
    }

    private function userFind($id): ?array
    {
        return $this->usersData()[(int) $id] ?? null;
    }

    // Display View User page
    public function show($id)
    {
        $user = $this->userFind($id);
        abort_if(! $user, 404);

        return view('pages.users.show', compact('user'));
    }

    // Display Edit User page
    public function edit($id)
    {
        $user = $this->userFind($id);
        abort_if(! $user, 404);

        return view('pages.users.edit', [
            'user'      => $user,
            'positions' => ['Conductor', 'Admin', 'User'],
            'statuses'  => ['Active', 'Inactive'],
        ]);
    }

    // Save the changes
    public function update(Request $request, $id)
    {
        abort_if(! $this->userFind($id), 404);

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'contact'  => 'nullable|string|max:20',
            'username' => 'required|string|max:50',
            'position' => 'required|in:Conductor,Admin,User',
            'status'   => 'required|in:Active,Inactive',
            'address'  => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. User::findOrFail($id)->update($data);

        return redirect()->route('users.show', $id)->with('success', 'User updated successfully.');
    }
}