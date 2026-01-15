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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->enum('service_type', ['wisata', 'kamar', 'tour_guide']);
            $table->enum('status', ['pending', 'paid', 'completed', 'cancelled'])
                ->default('pending');

            $table->unsignedBigInteger('service_id');
            $table->string('service_name');

            $table->decimal('price', 12, 2);
            $table->integer('quantity')->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
