<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ulasan_balasans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ulasan_id')
                  ->constrained('ulasans')
                  ->cascadeOnDelete();

            $table->foreignId('restaurant_id')
                  ->constrained('restaurants')
                  ->cascadeOnDelete();

            $table->text('balasan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_balasans');
    }
};
