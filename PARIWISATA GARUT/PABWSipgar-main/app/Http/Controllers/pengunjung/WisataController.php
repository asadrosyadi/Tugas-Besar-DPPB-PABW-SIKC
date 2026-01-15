<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Http\Request;
use App\Models\OrderItem;

class WisataController extends Controller
{
    /**
     * Display the shop homepage with products.
     */
    public function index(Request $request)
    {
        $query = Wisata::active();
        
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        $wisatas = $query->with('penyedia_wisata')->latest()->paginate(20);
        $categories = Wisata::active()->distinct()->pluck('category');
        
        return view('pengunjung.wisata.index', compact('wisatas', 'categories'));
    }

    /**
     * Display a single product.
     */
    public function show(Wisata $wisata)
    {
        // Load reviews with user data
        $wisata->load(['reviews.user', 'penyedia_wisata']);
        
        // Calculate sold count from completed orders
        $soldCount = OrderItem::where('service_type', 'wisata')
        ->where('service_id', $wisata->id)
        ->whereHas('order', function ($q) {
            $q->where('status', 'completed');
        })
        ->sum('quantity');
        // Calculate average rating
        $avgRating = $wisata->reviews()->avg('rating');
        $totalReview = $wisata->reviews()->count();

        
        $relatedWisata = Wisata::active()
            ->where('category', $wisata->category)
            ->where('id', '!=', $wisata->id)
            ->limit(4)
            ->get();
            
        return view('pengunjung.wisata.show', compact('wisata', 'relatedWisata', 'soldCount', 'avgRating', 'totalReview'));
    }
}
