<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('payment_status', ['unpaid','paid','refunded'])
                  ->default('unpaid')
                  ->after('status');

            // FIELD DUMMY PEMBAYARAN
            $table->string('payment_name')->nullable();
            $table->string('payment_bank')->nullable();
            $table->integer('payment_amount')->nullable();
            $table->string('payment_proof')->nullable();
        });
    }

    public function down()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'payment_name',
                'payment_bank',
                'payment_amount',
                'payment_proof'
            ]);
        });
    }
};