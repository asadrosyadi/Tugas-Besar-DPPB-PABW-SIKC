<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Check wisatas
$wisatas = \App\Models\Wisata::all();
echo "=== WISATA COUNT: " . $wisatas->count() . " ===\n";
foreach($wisatas as $w) {
    echo "ID: {$w->id}, Name: {$w->name}, Price: {$w->price}\n";
}

// Check orders
$orders = \App\Models\Order::all();
echo "\n=== ORDERS COUNT: " . $orders->count() . " ===\n";
foreach($orders as $o) {
    echo "ID: {$o->id}, User: {$o->user_id}, Total: {$o->total}, Status: {$o->status}\n";
}
