<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user() || ! in_array($request->user()->role, $roles, true)) {
            abort(403, 'You do not have access to this page.');
        }

        return $next($request);
    }

    /** Dashboard URL for each role, used after login. */
    public static function homeFor($user): string
    {
        return match ($user->role) {
            'admin'     => route('admin.dashboard'),      // change to your real admin route name
            'conductor' => route('conductor.dashboard'),  // change to yours, or use 'user.dashboard' for now
            default     => route('user.dashboard'),
        };
    }
}