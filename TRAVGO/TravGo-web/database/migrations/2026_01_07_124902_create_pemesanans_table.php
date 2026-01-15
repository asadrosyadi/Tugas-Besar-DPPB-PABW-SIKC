<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('paket_id')->constrained('pakets')->cascadeOnDelete();

            $table->string('nama_pemesan');
            $table->string('no_hp');
            $table->date('tanggal_berangkat');
            $table->unsignedInteger('jumlah_orang')->default(1);

            $table->decimal('harga_satuan', 12, 0)->default(0);
            $table->decimal('total_harga', 12, 0)->default(0);

            $table->enum('status', ['pending','diproses','selesai','batal'])->default('pending');
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
