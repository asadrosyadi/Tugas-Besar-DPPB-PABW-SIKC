<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;

class UserRestaurantController extends Controller
{
    public function index()
    {
       $restaurants = Restaurant::where('is_verified', 1)
    ->withAvg('ulasans', 'rating')
    ->withCount('ulasans')
    ->latest()
    ->get();

return view('restoran.index', compact('restaurants'));

    }

    public function show(Restaurant $restaurant)
    {
        abort_if(!$restaurant->is_verified, 404);

        return view('user.restaurants.show', compact('restaurant'));
    }
}
