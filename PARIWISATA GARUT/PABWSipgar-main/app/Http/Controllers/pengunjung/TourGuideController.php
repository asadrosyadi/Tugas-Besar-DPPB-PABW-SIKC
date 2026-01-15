<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\Order;


class TourGuideController extends Controller
{
    public function index(Request $request)
    {
        $query = TourGuide::where('is_active', true);

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $tourGuides = $query
            ->with('penyedia')
            ->latest()
            ->paginate(9);

        $ratings = Review::where('service_type', 'tour_guide')
            ->selectRaw('service_id, AVG(rating) as avg_rating, COUNT(*) as total_review')
            ->groupBy('service_id')
            ->get()
            ->keyBy('service_id');

        return view('tour_guides.index', compact('tourGuides', 'ratings'));
    }

    public function show(TourGuide $tourGuide)
    {
        abort_if(!$tourGuide->is_active, 404);

        $rating = Review::ratingSummary('tour_guide', $tourGuide->id);

        return view('tour_guides.show', compact('tourGuide', 'rating'));
    }

    public function order($tourGuideId)
{
    $tourGuide = TourGuide::findOrFail($tourGuideId);

    // logika order disini
    return view('tour_guides.order', compact('tourGuide'));
}

// Menampilkan form order
public function orderForm($tourGuideId)
{
    $tourGuide = TourGuide::findOrFail($tourGuideId);
    return view('tour_guides.order', compact('tourGuide'));
}

// Memproses form order
public function orderSubmit(Request $request, $tourGuideId)
{
    $tourGuide = TourGuide::findOrFail($tourGuideId);

    $request->validate([
        'date' => 'required|date',
        'days' => 'required|integer|min:1',
    ]);

    Order::create([
        'tour_guide_id' => $tourGuide->id,
        'user_id' => auth()->id(),
        'date' => $request->date,
        'days' => $request->days,
        'total_price' => $tourGuide->price_per_day * $request->days,
    ]);

    return redirect()->route('pengunjung.tour_guide.show', $tourGuide->id)
        ->with('success', 'Order berhasil dibuat!');
}

}
