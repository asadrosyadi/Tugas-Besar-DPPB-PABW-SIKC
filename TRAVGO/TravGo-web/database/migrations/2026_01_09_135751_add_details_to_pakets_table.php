<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pakets', function (Blueprint $table) {
            $table->string('hotel_nama')->nullable()->after('harga');
            $table->decimal('rating', 3, 1)->default(0)->after('hotel_nama');
            $table->integer('kapasitas')->default(1)->after('rating');
            $table->boolean('has_wifi')->default(false)->after('kapasitas');
            $table->boolean('has_pool')->default(false)->after('has_wifi');
            $table->boolean('has_restaurant')->default(false)->after('has_pool');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pakets', function (Blueprint $table) {
            $table->dropColumn(['hotel_nama', 'rating', 'kapasitas', 'has_wifi', 'has_pool', 'has_restaurant']);
        });
    }
};
