<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Halaman dashboard untuk admin.
     *
     * Memastikan hanya admin yang bisa mengakses.
     */
    public function admin()
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('dashboard.admin');
    }

    /**
     * Halaman dashboard untuk user biasa.
     */
    public function user()
    {
        return view('dashboard.user');
    }
}
