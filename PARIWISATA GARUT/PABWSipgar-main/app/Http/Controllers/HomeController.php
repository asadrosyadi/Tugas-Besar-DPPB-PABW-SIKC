<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use App\Models\Penginapan;
use App\Models\TourGuide;

class HomeController extends Controller
{
    public function index()
    {
        $wisatas = Wisata::where('is_active', true)->latest()->limit(6)->get();
        $penginapans = Penginapan::where('is_active', true)->latest()->limit(6)->get();
        $tourGuides = TourGuide::where('is_active', true)->latest()->limit(6)->get();

        return view('home', compact('wisatas', 'penginapans', 'tourGuides'));
    }
}
