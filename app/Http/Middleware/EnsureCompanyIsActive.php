<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyIsActive
{
    /** I-logout ang company account kung pending o suspended ang iyang company. */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'company') {
            $company = $user->company;

            if ($company && ! $company->isActive()) {
                $message = $company->status === 'suspended'
                    ? 'Ang imong company na-suspend sa admin. Kontaka ang terminal office.'
                    : 'Ang imong company wala pa na-approve sa admin.';

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors(['email' => $message]);
            }
        }

        return $next($request);
    }
}
