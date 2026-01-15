<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::query()
            ->where('is_verified', true);

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $restaurants = $query->latest()->paginate(9);

        return view('restaurant.index', compact('restaurants'));
    }

    public function show(Restaurant $restaurant)
    {
        if (! $restaurant->is_verified) {
            abort(404);
        }

        $restaurant->load([
            'ulasans.user',
            'ulasans.balasan'
        ]);

        $ratingRataRata = $restaurant->ulasans()->avg('rating');

        return view('restaurant.show', [
            'restaurant' => $restaurant,
            'ratingRataRata' => $ratingRataRata
        ]);
    }

    public function create()
    {
        return view('restoran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'address' => 'required',
            'phone'   => 'required',
        ]);

        Restaurant::create([
            'user_id' => auth()->id(),
            'name'    => $request->name,
            'address' => $request->address,
            'phone'   => $request->phone,
        ]);

        return redirect('/dashboard/restoran')
            ->with('success', 'Data restoran disimpan');
    }

    public function edit(Restaurant $restaurant)
    {
        return view('restoran.edit', compact('restaurant'));
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $restaurant->update($request->all());

        return back()->with('success', 'Data diupdate');
    }

     public function ajaxSearch(Request $request)
{
    $restaurants = Restaurant::where('is_verified', true)
        ->where(function ($q) use ($request) {
            $q->where('name', 'like', "%{$request->q}%")
              ->orWhere('address', 'like', "%{$request->q}%");
        })
        ->latest()
        ->take(9)
        ->get();

    return response()->json($restaurants);
}

    public function ajaxRekomendasi()
{
    $restaurants = Restaurant::where('is_verified', true)
        ->latest()
        ->take(9)
        ->get();

    return response()->json($restaurants);
}
}


