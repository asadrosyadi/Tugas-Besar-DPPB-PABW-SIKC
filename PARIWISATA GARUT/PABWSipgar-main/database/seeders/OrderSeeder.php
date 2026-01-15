<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Wisata;
use App\Models\Kamar;
use App\Models\TourGuide;

class OrderSeeder extends Seeder
{
	public function run()
	{
		$buyer = User::where('email', 'test@example.com')->first() ?: User::where('role', 'pengunjung')->first();
		if (! $buyer) return;

		$wisata = Wisata::first();
		$kamar = Kamar::first();
		$guide = TourGuide::first();

		// Create 2 sample orders
		for ($i = 1; $i <= 2; $i++) {
			$order = Order::create([
				'user_id' => $buyer->id,
				'total' => 0,
				'status' => $i === 1 ? 'completed' : 'paid',
				'payment_method' => 'manual',
				'phone' => '0812345678' . $i,
				'notes' => 'Sample order #' . $i,
			]);

			$total = 0;

			if ($wisata && $i === 1) {
				$price = (float) ($wisata->price ?? 0);
				OrderItem::create([
					'order_id' => $order->id,
					'service_type' => 'wisata',
					'service_id' => $wisata->id,
					'service_name' => $wisata->name,
					'price' => $price,
					'quantity' => 1,
					'subtotal' => $price,
                    'start_date' => now()->toDateString(), // 🔥 WAJIB
                    'end_date' => null,
				]);
				$total += $price;
			}

			if ($kamar) {
				$price = (float) ($kamar->price_per_night ?? 0);
				OrderItem::create([
					'order_id' => $order->id,
					'service_type' => 'kamar',
					'service_id' => $kamar->id,
					'service_name' => $kamar->name ?? $kamar->type,
					'price' => $price,
					'quantity' => 1,
					'subtotal' => $price,
                    'start_date' => now()->toDateString(), // 🔥 WAJIB
                    'end_date' => null,
                     ]);
				$total += $price;
			}

			if ($guide && $i === 2) {
				$price = (float) ($guide->price_per_day ?? 0);
				OrderItem::create([
					'order_id' => $order->id,
					'service_type' => 'tour_guide',
					'service_id' => $guide->id,
					'service_name' => $guide->name,
					'price' => $price,
					'quantity' => 1,
					'subtotal' => $price,
                    'start_date' => now()->toDateString(), // 🔥 WAJIB
                    'end_date' => null,
				]);
				$total += $price;
			}

			$order->update(['total' => $total]);
		}
	}
}

