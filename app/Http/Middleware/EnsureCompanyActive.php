<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Company accounts can only use the portal once an admin has approved them. */
class EnsureCompanyActive
{
    public function handle(Request $request, Closure $next)
    {
        $company = $request->user()?->company;

        if (! $company || ! $company->isActive()) {
            return response()->view('company.pending', ['company' => $company]);
        }

        return $next($request);
    }
}
