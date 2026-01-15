<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Penginapan;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class PenginapanController extends Controller
{
    /**
     * List penginapan
     */
    public function index(Request $request)
    {
        $query = Penginapan::where('is_active', 1);

        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $penginapans = $query->latest()->paginate(12);
        $locations   = Penginapan::where('is_active', 1)
                        ->distinct()->pluck('location');

        return view('pengunjung.penginapan.index', compact(
            'penginapans',
            'locations'
        ));
    }

    /**
     * Detail penginapan
     */
    public function show(Penginapan $penginapan)
    {
        $penginapan->load([
            'kamars',
            'reviews.user',
            'penyedia_penginapan'
        ]);

        $soldCount = OrderItem::where('service_type', 'penginapan')
            ->where('service_id', $penginapan->id)
            ->whereHas('order', fn ($q) => $q->where('status', 'completed'))
            ->sum('quantity');

        $avgRating   = round($penginapan->reviews->avg('rating') ?? 0, 1);
        $reviewCount = $penginapan->reviews->count();

        $relatedPenginapan = Penginapan::where('is_active', 1)
            ->where('location', $penginapan->location)
            ->where('id', '!=', $penginapan->id)
            ->limit(4)
            ->get();

        return view('pengunjung.penginapan.show', compact(
            'penginapan',
            'soldCount',
            'avgRating',
            'reviewCount',
            'relatedPenginapan'
        ));
    }

    /**
     * Tampilkan form booking penginapan
     */
    public function orderForm($penginapanId)
    {
        $penginapan = Penginapan::findOrFail($penginapanId);
        return view('pengunjung.penginapan.order', compact('penginapan'));
    }

    /**
     * Submit booking penginapan
     */
    public function orderSubmit(Request $request, $penginapanId)
    {
        $penginapan = Penginapan::findOrFail($penginapanId);

        $request->validate([
            'check_in' => 'required|date',
            'nights'   => 'required|integer|min:1',
        ]);

        // Simpan ke tabel order
        OrderItem::create([
            'service_type' => 'penginapan',
            'service_id'   => $penginapan->id,
            'user_id'      => auth()->id(), // pastikan user login
            'quantity'     => $request->nights,
            'price'        => $penginapan->price_per_night * $request->nights,
        ]);

        // Flash message sukses
        return redirect()->route('pengunjung.penginapan.show', $penginapan->id)
            ->with('success', 'Booking penginapan berhasil!');
    }
}
