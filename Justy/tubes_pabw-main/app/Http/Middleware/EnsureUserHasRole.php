<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     * Usage in controller: $this->middleware(\App\Http\Middleware\EnsureUserHasRole::class . ':admin')->only([...]);
     * Or in route: ->middleware(\App\Http\Middleware\EnsureUserHasRole::class . ':admin')
     */
    public function handle(Request $request, Closure $next, $roles = null)
    {
        if (!Auth::check()) {
            abort(403);
        }

        if (!$roles) {
            // No role specified, allow
            return $next($request);
        }

        $allowed = array_map('trim', explode(',', $roles));

        $userRole = Auth::user()->role ?? null;

        if (!in_array($userRole, $allowed, true)) {
            abort(403);
        }

        return $next($request);
    }
}
