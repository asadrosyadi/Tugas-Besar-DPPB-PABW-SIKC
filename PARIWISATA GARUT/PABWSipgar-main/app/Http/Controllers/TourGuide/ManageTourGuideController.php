<?php
namespace App\Http\Controllers\TourGuide;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageTourGuideController extends Controller
{
    // Daftar Wisata yang bisa diikuti
    public function index()
    {
        $userId = Auth::id();
        $tourGuides = TourGuide::where('user_id', $userId)->with('wisata')->get();
        $wisatas = Wisata::all();
        return view('tourGuide.guides.index', compact('tourGuides', 'wisatas'));
    }

    // Bergabung dengan Wisata
    public function joinWisata(Request $request, TourGuide $tourGuide)
    {
        $request->validate([
            'wisata_id' => 'required|exists:wisatas,id',
        ]);

        $tourGuide->wisata()->syncWithoutDetaching([
            $request->wisata_id => ['is_active' => true, 'joined_at' => now()]
        ]);

        return back()->with('success', 'Berhasil bergabung dengan wisata.');
    }

    // Berhenti dari Wisata
    public function leaveWisata(TourGuide $tourGuide, $wisataId)
    {
        $tourGuide->wisata()->updateExistingPivot($wisataId, ['is_active' => false]);
        return back()->with('success', 'Tour guide berhenti dari wisata ini.');
    }
}
