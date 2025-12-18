<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePortalAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        $authDisabled = filter_var(env('APP_DISABLE_AUTH', false), FILTER_VALIDATE_BOOLEAN);
        if ($authDisabled) {
            return $next($request);
        }

        if ($request->session()->get('portal_authenticated', false)) {
            return $next($request);
        }

        // Sta login-routes altijd toe; anders redirect naar login op de host van APP_URL.
        return response('', 303)->header('Location', '/login');
    }
}
