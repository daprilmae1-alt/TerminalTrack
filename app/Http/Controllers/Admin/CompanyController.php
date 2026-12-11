<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    /** Listahan sa tanang registered company. */
    public function index(Request $request)
    {
        $companies = Company::query()
            ->with('user')
            ->search($request->query('search'))
            ->status($request->query('status'))
            // Ihapon ang vehicles kung naay vehicles.company_id
            ->when(Schema::hasColumn('vehicles', 'company_id'), fn ($q) => $q->withCount('vehicles'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    /** Mag-add ug company ug sabay himo sa iyang login account. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
            'address'        => ['nullable', 'string', 'max:255'],
            'password'       => ['nullable', 'string', 'min:8'],
        ]);

        $typedPassword = $data['password'] ?? null;
        $plainPassword = $typedPassword ?: Str::password(10, symbols: false);

        DB::transaction(function () use ($data, $plainPassword) {
            // Ang 'password' naka-'hashed' cast na sa User model, so plain ang ihatag.
            $user = User::create([
                'name'     => $data['contact_person'],
                'username' => $this->makeUniqueUsername($data['email']),
                'email'    => $data['email'],
                'password' => $plainPassword,
                'role'     => 'company',
            ]);

            Company::create([
                'user_id'        => $user->id,
                'name'           => $data['name'],
                'contact_person' => $data['contact_person'],
                'contact_number' => $data['contact_number'],
                'address'        => $data['address'] ?? null,
                'status'         => 'active', // gi-add sa admin, so active dayon
            ]);
        });

        return redirect()->route('admin.companies.index')
            ->with('success', 'Company added.')
            ->with('temp_password', $typedPassword ? null : $plainPassword);
    }

    public function edit(Company $company)
    {
        $company->load('user');

        return view('admin.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'email'          => ['required', 'email', 'max:255',
                                 Rule::unique('users', 'email')->ignore($company->user_id)],
            'address'        => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($company, $data) {
            $company->update([
                'name'           => $data['name'],
                'contact_person' => $data['contact_person'],
                'contact_number' => $data['contact_number'],
                'address'        => $data['address'] ?? null,
            ]);

            // Sunda ang login account (email ug display name).
            $company->user?->update([
                'name'  => $data['contact_person'],
                'email' => $data['email'],
            ]);
        });

        return redirect()->route('admin.companies.index')->with('success', 'Company updated.');
    }

    /** Approve, suspend, o i-activate balik ang company. */
    public function updateStatus(Request $request, Company $company)
    {
        $status = $request->validate([
            'status' => ['required', Rule::in(Company::STATUSES)],
        ])['status'];

        $company->update(['status' => $status]);

        $label = [
            'active'    => 'activated',
            'suspended' => 'suspended',
            'pending'   => 'set to pending',
        ][$status];

        return back()->with('success', "{$company->name} {$label}.");
    }

    /** I-reset ang password sa company account. */
    public function resetPassword(Company $company)
    {
        $user = $company->user;

        if (! $user) {
            return back()->with('error', 'Walay login account nga konektado sa kani nga company.');
        }

        $newPassword = Str::password(10, symbols: false);
        $user->update(['password' => $newPassword]); // naka-'hashed' cast na

        return back()
            ->with('success', "Password sa {$company->name} na-reset.")
            ->with('temp_password', $newPassword);
    }

    /** Himo ug username gikan sa email, ug siguroha nga dili parehas sa uban. */
    private function makeUniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '') ?: 'company';
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        return $username;
    }
}
