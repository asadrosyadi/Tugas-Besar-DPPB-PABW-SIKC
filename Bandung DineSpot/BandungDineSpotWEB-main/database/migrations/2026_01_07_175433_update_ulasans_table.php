<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {

            // relasi ke reservasi
            if (!Schema::hasColumn('ulasans', 'reservasi_id')) {
                $table->foreignId('reservasi_id')
                      ->nullable()
                      ->after('restaurant_id')
                      ->constrained('reservasis')
                      ->cascadeOnDelete();
            }

            // soft delete untuk admin
            if (!Schema::hasColumn('ulasans', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            if (Schema::hasColumn('ulasans', 'reservasi_id')) {
                $table->dropForeign(['reservasi_id']);
                $table->dropColumn('reservasi_id');
            }

            if (Schema::hasColumn('ulasans', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
