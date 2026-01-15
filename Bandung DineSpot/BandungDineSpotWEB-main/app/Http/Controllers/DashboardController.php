<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function user()
{
    $reservasis = Reservasi::with([
            'restaurant',
            'rescheduleRequests' => function ($q) {
                $q->latest();
            },
            'pembayaran'
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('dashboard.user.index', compact('reservasis'));
}

    public function restoran()
{
    $restaurant = auth()->user()->restaurant;

    if (!$restaurant) {
        return view('dashboard.restaurant.index', [
            'restaurant'     => null,
            'totalReservasi' => 0,
            'pending'        => 0,
            'datang'         => 0,
            'tidakDatang'    => 0,
            'totalUangMasuk' => 0,
            'totalUlasan'    => 0,
        ]);
    }

    $totalReservasi = Reservasi::where('restaurant_id', $restaurant->id)->count();

    $pending = Reservasi::where('restaurant_id', $restaurant->id)
        ->where('status', 'pending')
        ->count();

    $datang = Reservasi::where('restaurant_id', $restaurant->id)
        ->where('status_kedatangan', 'datang')
        ->count();

    $tidakDatang = Reservasi::where('restaurant_id', $restaurant->id)
        ->where('status_kedatangan', 'tidak_datang')
        ->count();

    $totalUangMasuk = \App\Models\Pembayaran::whereHas('reservasi', function ($q) use ($restaurant) {
        $q->where('restaurant_id', $restaurant->id);
    })
    ->where('status', 'paid')
    ->sum('jumlah');

    $totalUlasan = Ulasan::where('restaurant_id', $restaurant->id)->count();

    return view('dashboard.restaurant.index', compact(
        'restaurant',
        'totalReservasi',
        'pending',
        'datang',
        'tidakDatang',
        'totalUangMasuk',
        'totalUlasan'
    ));
}

    public function restoranReservasi()
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant) {
            return redirect()
                ->route('dashboard.restoran')
                ->with('warning', 'Data restoran belum tersedia.');
        }

        $reservasis = Reservasi::with('user')
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        return view('dashboard.restaurant.reservasi', compact('reservasis'));
    }

    public function admin()
{
    return view('dashboard.admin.index', [
        'totalUsers'         => User::where('role', 'user')->count(),
        'totalRestaurants'   => Restaurant::count(),
        'pendingRestaurants' => Restaurant::where('is_verified', false)->count(),
    ]);
}

    public function adminRestoran()
    {
        $restaurants = Restaurant::latest()->get();

        return view('dashboard.admin.restoran', compact('restaurants'));
    }

    public function adminReservasi()
    {
        $reservasis = Reservasi::with(['user', 'restaurant'])
            ->latest()
            ->get();

        return view('dashboard.admin.reservasi', compact('reservasis'));
    }

    public function verifyRestaurant(Restaurant $restaurant)
{
    if (! $restaurant->is_verified) {
        $restaurant->update([
            'is_verified' => true
        ]);
    }

    return back()->with('success', 'Restoran berhasil diverifikasi.');
}

    public function profilRestoran()
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant) {
            return redirect()
                ->route('dashboard.restoran')
                ->with('warning', 'Data restoran belum tersedia.');
        }

        return view('dashboard.restaurant.profil', compact('restaurant'));
    }

    

    public function updateProfilRestoran(Request $request)
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant) {
            return redirect()
                ->route('dashboard.restoran')
                ->with('warning', 'Data restoran belum tersedia.');
        }

        $request->validate([
            'name'      => 'required|string|max:255',
            'address'   => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'address', 'phone', 'deskripsi');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('restaurants', 'public');
        }

        $restaurant->update($data);

        return back()->with('success', 'Profil restoran berhasil diperbarui.');
    }

    public function destroyRestaurant(Restaurant $restaurant)
{
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    $restaurant->delete();

    return back()->with('success', 'Restoran berhasil dihapus.');
}

public function ulasan()
    {
        $restaurant = auth()->user()->restaurant;

        $ulasans = Ulasan::where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        return view('dashboard.restaurant.ulasan', compact('ulasans'));
    }

}
