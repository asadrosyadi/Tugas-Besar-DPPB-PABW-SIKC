<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('kategori')
            ->where('aktif', true)
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact('pakets'));
    }

    public function pakets(Request $request)
    {
        $q = $request->q;

        $pakets = Paket::with('kategori')
            ->where('aktif', true)
            ->when($q, function ($query) use ($q) {
                $query->where('nama', 'like', "%$q%")
                      ->orWhereHas('kategori', function ($qq) use ($q) {
                          $qq->where('nama', 'like', "%$q%");
                      });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pengunjung.pakets.index', compact('pakets'));
    }
}
