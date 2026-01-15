<?php

namespace App\Http\Controllers\PenyediaPenginapan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Penginapan;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar pesanan untuk penyedia penginapan
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Ambil penginapan dan kamar milik user
        $penginapanIds = Penginapan::where('user_id', $userId)->pluck('id');
        $kamarIds = Kamar::whereIn('penginapan_id', $penginapanIds)->pluck('id');

        // Ambil order_id dari order_items yang terkait penginapan/kamar user
        $orderIds = OrderItem::where(function($q) use ($penginapanIds, $kamarIds) {
            $q->where('service_type', 'penginapan')->whereIn('service_id', $penginapanIds)
              ->orWhere(function($q2) use ($kamarIds) {
                  $q2->where('service_type', 'kamar')->whereIn('service_id', $kamarIds);
              });
        })->pluck('order_id')->unique();

        // Ambil order beserta items yang relevan
        $orders = Order::with(['user', 'items' => function($q) use ($penginapanIds, $kamarIds) {
            $q->where(function($q2) use ($penginapanIds, $kamarIds) {
                $q2->where('service_type', 'penginapan')->whereIn('service_id', $penginapanIds)
                   ->orWhere(function($q3) use ($kamarIds) {
                       $q3->where('service_type', 'kamar')->whereIn('service_id', $kamarIds);
                   });
            });
        }, 'items.service'])
        ->whereIn('id', $orderIds)
        ->latest();

        // Filter status jika ada
        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }

        $orders = $orders->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('penyediaPenginapan.orders.partials.table', compact('orders'))->render(),
            ]);
        }

        return view('penyediaPenginapan.orders.index', compact('orders'));
    }

    /**
     * Tampilkan detail order
     */
    public function show(Order $order)
    {
        $userId = Auth::id();

        $penginapanIds = Penginapan::where('user_id', $userId)->pluck('id');
        $kamarIds = Kamar::whereIn('penginapan_id', $penginapanIds)->pluck('id');

        // Pastikan order memiliki setidaknya satu item milik user
        $has = OrderItem::where('order_id', $order->id)
            ->where(function($q) use ($penginapanIds, $kamarIds) {
                $q->where(function($q2) use ($penginapanIds) {
                    $q2->where('service_type', 'penginapan')
                       ->whereIn('service_id', $penginapanIds);
                })->orWhere(function($q3) use ($kamarIds) {
                    $q3->where('service_type', 'kamar')
                       ->whereIn('service_id', $kamarIds);
                });
            })->exists();

        if (!$has) abort(403, 'Anda tidak berhak melihat detail pesanan ini');

        // Load hanya items milik user
        $order->load(['user', 'items' => function($q) use ($penginapanIds, $kamarIds) {
            $q->where(function($q2) use ($penginapanIds, $kamarIds) {
                $q2->where('service_type', 'penginapan')->whereIn('service_id', $penginapanIds)
                   ->orWhere(function($q3) use ($kamarIds) {
                       $q3->where('service_type', 'kamar')->whereIn('service_id', $kamarIds);
                   });
            });
        }, 'items.service']);

        return view('penyediaPenginapan.orders.show', compact('order'));
    }

    /**
     * Proses pesanan (ubah status menjadi processing)
     */
    public function process(Order $order)
    {
        if ($order->status !== 'paid') {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Pesanan tidak dalam status yang tepat'], 400);
            }
            return back()->with('error', 'Pesanan tidak dapat diproses');
        }

        $order->update(['status' => 'processing']);

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pesanan sedang diproses']);
        }

        return back()->with('success', 'Pesanan sedang diproses');
    }
}
