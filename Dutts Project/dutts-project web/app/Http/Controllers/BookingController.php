<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function view(){
        $bookings = Booking::latest()->get();
        return view('admin.Home', compact('bookings'));
    }

    public function create(){
        return view('Booking'); // halaman form booking lo
    }

     public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'kontak' => 'required',
            'detail' => 'required',
            'waktu' => 'required',
        ]);

        Booking::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kontak' => $request->kontak,
            'detail' => $request->detail,
            'waktu' => $request->waktu,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('booking.create')->with('success', 'Booking Berhasil Dibuat!');
    }

     public function destroy($id) {
        Booking::findOrFail($id)->delete();
        return back()->with('success', 'Booking berhasil dihapus!');
    }
}
