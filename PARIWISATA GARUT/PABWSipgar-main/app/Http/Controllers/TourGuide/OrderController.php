<?php

namespace App\Http\Controllers\TourGuide;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $tourGuideIds = TourGuide::where('user_id', $user->id)->pluck('id');

    $orderIds = \App\Models\OrderItem::where('service_type', 'tour_guide')
        ->whereIn('service_id', $tourGuideIds)
        ->pluck('order_id')->unique();

    $orders = \App\Models\Order::with(['user', 'items.service'])
        ->whereIn('id', $orderIds)
        ->latest()->paginate(10);

    return view('tourGuide.orders.index', compact('orders'));
}


    public function show(Order $order)
    {
        $user = Auth::user();

        // Verify this order contains this provider's tour guide service
        $has = DB::table('order_items')
            ->where('order_items.order_id', $order->id)
            ->where('order_items.service_type', 'tour_guide')
            ->join('tour_guides', 'order_items.service_id', '=', 'tour_guides.id')
            ->where('tour_guides.user_id', $user->id)
            ->exists();

        if (! $has) abort(403);

        $order->load(['user', 'items.service']);

        $kurirs = User::where('role', 'kurir')->where('is_approved', true)->get();

        return view('tourGuide.orders.show', compact('order', 'kurirs'));
    }
}
