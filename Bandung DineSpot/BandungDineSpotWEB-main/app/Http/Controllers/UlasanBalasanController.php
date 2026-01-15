<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\UlasanBalasan;
use Illuminate\Http\Request;

class UlasanBalasanController extends Controller
{
    public function index()
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant) {
            abort(403);
        }

        $ulasans = Ulasan::with('balasan', 'user')
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        return view('dashboard.restaurant.ulasan', compact('ulasans'));
    }

    public function store(Request $request, Ulasan $ulasan)
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant || $ulasan->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        if ($ulasan->balasan) {
            return back()->with('error', 'Ulasan ini sudah dibalas.');
        }

        $request->validate([
            'balasan' => 'required|string|max:1000',
        ]);

        UlasanBalasan::create([
            'ulasan_id'     => $ulasan->id,
            'restaurant_id' => $restaurant->id,
            'balasan'       => $request->balasan,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    /**
     * ADMIN: hapus ulasan
     */
    public function destroy(Ulasan $ulasan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

      
}

  

