<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class penyediaWisata
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'penyedia_wisata') {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
