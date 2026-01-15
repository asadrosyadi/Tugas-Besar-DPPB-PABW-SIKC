<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {

            // GANTI total_bayar → jumlah
            $table->renameColumn('total_bayar', 'jumlah');

            // TAMBAH KOLOM BARU
            $table->string('nama_pengirim')->nullable()->after('reservasi_id');
            $table->string('bank_pengirim')->nullable()->after('nama_pengirim');
            $table->string('bukti_pembayaran')->nullable()->after('jumlah');
            $table->timestamp('paid_at')->nullable()->after('status');

            // UPDATE ENUM STATUS
            $table->enum('status', ['unpaid', 'paid', 'refunded'])
                  ->default('unpaid')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->renameColumn('jumlah', 'total_bayar');
            $table->dropColumn([
                'nama_pengirim',
                'bank_pengirim',
                'bukti_pembayaran',
                'paid_at'
            ]);
        });
    }
};
