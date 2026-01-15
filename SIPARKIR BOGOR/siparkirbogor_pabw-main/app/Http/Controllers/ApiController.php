<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LokasiParkir;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil',
                'user' => $user,
                'token' => $token
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Email atau Password salah',
        ], 401);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function getLokasi()
    {
        $data = LokasiParkir::all();
        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);
    }

    public function storeReservasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'lokasi_id' => 'required|exists:lokasi_parkir,id',
            'plat_nomor' => 'required|string',
            'jam_mulai' => 'required', 
            'durasi' => 'required|integer',
            'tanggal_reservasi' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 400);
        }

        $lokasi = LokasiParkir::find($request->lokasi_id);

        if (!$lokasi || $lokasi->slot_tersedia <= 0) {
            return response()->json(['status' => 'error', 'message' => 'Slot Penuh!'], 400);
        }

        $reservasi = Reservasi::create([
            'user_id' => $request->user_id,
            'lokasi_id' => $request->lokasi_id,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'lantai' => 'Area Umum', 
            'jam_mulai' => $request->jam_mulai, 
            'durasi' => $request->durasi,
            'tanggal_reservasi' => $request->tanggal_reservasi, 
            'status' => 'paid',
        ]);

        $totalBayar = $lokasi->harga_per_jam * $request->durasi;
        
        Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'total_bayar' => $totalBayar,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'success',
            'waktu_bayar' => now(),
        ]);

        $lokasi->decrement('slot_tersedia');

        return response()->json([
            'status' => 'success',
            'message' => 'Booking Berhasil',
            'data' => $reservasi
        ], 201);
    }

    public function selesaikanReservasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservasi_id' => 'required|exists:reservasi,id', 
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 400);
        }

        $reservasi = Reservasi::find($request->reservasi_id);
        
        if ($reservasi->status === 'completed') {
            return response()->json(['status' => 'error', 'message' => 'Reservasi ini sudah selesai.'], 400);
        }

        $reservasi->update(['status' => 'completed']);

        $lokasi = LokasiParkir::find($reservasi->lokasi_id);
        if ($lokasi && $lokasi->slot_tersedia < $lokasi->total_kapasitas) {
            $lokasi->increment('slot_tersedia');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Parkir Selesai. Terima kasih!',
        ], 200);
    }   

    public function getHistory(Request $request)
    {
        if (!$request->has('user_id')) {
            return response()->json(['status' => 'error', 'message' => 'User ID required'], 400);
        }

        $history = Reservasi::with('lokasi') 
                    ->where('user_id', $request->user_id)
                    ->where('status', 'completed')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => $history
        ], 200);
    }
}