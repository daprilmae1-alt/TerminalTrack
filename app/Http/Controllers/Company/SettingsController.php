<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\TerminalRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public const TIMEZONES = [
        'Asia/Manila'   => 'Asia/Manila (UTC+08:00)',
        'Asia/Singapore'=> 'Asia/Singapore (UTC+08:00)',
        'Asia/Tokyo'    => 'Asia/Tokyo (UTC+09:00)',
        'UTC'           => 'UTC (UTC+00:00)',
    ];

    public const DATE_FORMATS = ['M j, Y', 'd/m/Y', 'm/d/Y', 'Y-m-d'];

    public function index(Request $request)
    {
        return view('company.settings.index', [
            'settings'    => CompanySetting::forUser($request->user()->id),
            'routes'      => TerminalRoute::owned()->orderBy('origin')->get(),
            'timezones'   => self::TIMEZONES,
            'dateFormats' => self::DATE_FORMATS,
        ]);
    }

    public function update(Request $request)
    {
        $uid = $request->user()->id;

        $v = $request->validate([
            'language'         => ['required', Rule::in(['en', 'fil'])],
            'timezone'         => ['required', Rule::in(array_keys(self::TIMEZONES))],
            'currency'         => ['required', Rule::in(['PHP', 'USD'])],
            'date_format'      => ['required', Rule::in(self::DATE_FORMATS)],
            'default_range'    => ['required', Rule::in(['today', 'last_7', 'last_30', 'this_month'])],
            'default_route_id' => ['nullable', Rule::exists('terminal_routes', 'id')->where('user_id', $uid)],
            'rows_per_page'    => ['required', Rule::in([10, 25, 50, 100])],
        ]);

        // Checkboxes: unchecked boxes are not sent, so read them as booleans
        $v['notify_trips']      = $request->boolean('notify_trips');
        $v['notify_unassigned'] = $request->boolean('notify_unassigned');
        $v['notify_daily']      = $request->boolean('notify_daily');
        $v['include_fees']      = $request->boolean('include_fees');

        CompanySetting::forUser($uid)->update($v);

        return redirect()->route('company.settings.index')->with('success', 'Settings saved.');
    }

    public function reset(Request $request)
    {
        CompanySetting::where('user_id', $request->user()->id)->delete();

        return redirect()->route('company.settings.index')->with('success', 'Settings reset to default.');
    }
}