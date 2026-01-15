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
    Schema::create('reservasi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
        $table->foreignId('lokasi_id')->constrained('lokasi_parkir')->onDelete('cascade');
        $table->string('lantai');
        $table->time('jam_mulai');
        $table->integer('durasi'); 
        $table->date('tanggal_reservasi'); 
        $table->enum('status', ['pending', 'paid', 'completed', 'cancelled'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
