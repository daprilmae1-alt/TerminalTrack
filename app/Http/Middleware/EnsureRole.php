<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Usage: EnsureRole::class.':company'  (or ':user').  Reads users.role. */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }
        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Wrong portal: company <-> passenger bounce to their own home; any other role (e.g. your admin) gets 403 here.
        $home = $user->homeRoute();
        abort_if($home === null, 403, 'This area is for company and passenger accounts.');

        return redirect()->route($home);
    }
}
