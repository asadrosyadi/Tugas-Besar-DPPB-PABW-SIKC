<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemesanans', 'nama_pemesan')) {
                $table->string('nama_pemesan')->after('paket_id');
            }

            if (!Schema::hasColumn('pemesanans', 'no_hp')) {
                $table->string('no_hp', 20)->nullable()->after('nama_pemesan');
            }

            if (!Schema::hasColumn('pemesanans', 'tanggal_berangkat')) {
                $table->date('tanggal_berangkat')->nullable()->after('no_hp');
            }

            if (!Schema::hasColumn('pemesanans', 'jumlah_orang')) {
                $table->unsignedInteger('jumlah_orang')->default(1)->after('tanggal_berangkat');
            }

            if (!Schema::hasColumn('pemesanans', 'harga_satuan')) {
                $table->unsignedBigInteger('harga_satuan')->default(0)->after('jumlah_orang');
            }

            if (!Schema::hasColumn('pemesanans', 'total_harga')) {
                $table->unsignedBigInteger('total_harga')->default(0)->after('harga_satuan');
            }

            if (!Schema::hasColumn('pemesanans', 'status')) {
                $table->string('status')->default('pending')->after('total_harga');
            }

            if (!Schema::hasColumn('pemesanans', 'catatan')) {
                $table->text('catatan')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pemesan',
                'no_hp',
                'tanggal_berangkat',
                'jumlah_orang',
                'harga_satuan',
                'total_harga',
                'status',
                'catatan',
            ]);
        });
    }
};
