<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Reservasi;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalRestoran' => Restaurant::count(),
            'totalTerverifikasi' => Restaurant::where('is_verified', true)->count(),
            'totalReservasi' => Reservasi::count(),
        ]);
    }

    public function restoran()
    {
        $restaurants = Restaurant::latest()->get();
        return view('admin.restoran', compact('restaurants'));
    }

    public function verifyRestoran($id)
    {
        Restaurant::whereId($id)->update(['is_verified' => true]);
        return back()->with('success', 'Restoran diverifikasi');
    }

    public function reservasi()
    {
        $reservasis = Reservasi::with(['user','restaurant'])
            ->latest()
            ->get();

        return view('admin.reservasi', compact('reservasis'));
    }
}
