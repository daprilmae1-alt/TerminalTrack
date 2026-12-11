<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    private const USER_KEYS = [
        'notify_departure', 'notify_lost_found', 'notify_daily_sales',
        'notify_low_seats', 'notify_weekly', 'two_factor', 'session_timeout',
    ];

    public function index(Request $request)
    {
        $prefix = 'user.' . $request->user()->id . '.';

        // Global terminal settings
        $settings = collect(Setting::allAsArray())
            ->reject(fn ($v, $k) => str_starts_with($k, 'user.'))
            ->all();

        foreach (Setting::allAsArray($prefix) as $key => $value) {
            $settings[substr($key, strlen($prefix))] = $value;
        }

        return view('pages.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'logo'               => ['nullable', 'file', 'mimes:png,svg', 'max:2048'],
            'terminal_name'      => ['required', 'string', 'max:120'],
            'terminal_code'      => ['nullable', 'string', 'max:30'],
            'contact_number'     => ['nullable', 'string', 'max:30'],
            'contact_email'      => ['nullable', 'email', 'max:120'],
            'terminal_address'   => ['nullable', 'string', 'max:255'],

            'opening_time'       => ['required', 'date_format:H:i'],
            'closing_time'       => ['required', 'date_format:H:i'],
            'terminal_fee'       => ['nullable', 'numeric', 'min:0'],
            'boarding_window'    => ['nullable', 'integer', 'min:0', 'max:240'],
            'timezone'           => ['required', 'timezone'],
            'date_format'        => ['required', Rule::in(['M j, Y', 'd/m/Y', 'm/d/Y', 'Y-m-d'])],

            'notify_departure'   => ['boolean'],
            'notify_lost_found'  => ['boolean'],
            'notify_daily_sales' => ['boolean'],
            'notify_low_seats'   => ['boolean'],
            'notify_weekly'      => ['boolean'],
            'two_factor'         => ['boolean'],
            'session_timeout'    => ['required', 'in:15,30,60,120'],

            'current_password'   => ['nullable', 'required_with:password', 'current_password'],
            'password'           => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = $request->user();

        // ---- Logo upload ----
        $global = collect($data)->only([
            'terminal_name', 'terminal_code', 'contact_number', 'contact_email',
            'terminal_address', 'opening_time', 'closing_time', 'terminal_fee',
            'boarding_window', 'timezone', 'date_format',
        ])->all();

        if ($request->hasFile('logo')) {
            $old = Setting::where('key', 'logo_path')->value('value');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $global['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        Setting::setMany($global);

        $prefix = 'user.' . $user->id . '.';
        $prefs = [];
        foreach (self::USER_KEYS as $key) {
            $prefs[$prefix . $key] = $data[$key] ?? 0;
        }
        Setting::setMany($prefs);

        // ---- Password change ----
        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        return redirect()->route('settings.index')->with('success', 'Settings saved successfully.');
    }
}