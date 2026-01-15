<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    // Cek apakah tabel sudah ada sebelum mencoba membuatnya
    if (!Schema::hasTable('antrians')) {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('puskesmas_id')->constrained()->cascadeOnDelete();
            $table->foreignId('poli_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dokter_id')->nullable()->constrained('dokters')->nullOnDelete();
            $table->date('queue_date');
            $table->integer('queue_number');
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status', ['waiting','called','attended','canceled'])->default('waiting');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['puskesmas_id', 'poli_id', 'queue_date', 'queue_number'], 'antrian_unique_per_day');
            $table->index(['puskesmas_id','poli_id','queue_date','status']);
        });
    }
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('antrians');
    }
};
