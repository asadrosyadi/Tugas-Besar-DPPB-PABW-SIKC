<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reschedule_requests', function (Blueprint $table) {

            $table->renameColumn('old_time', 'jadwal_lama');
            $table->renameColumn('new_time', 'jadwal_baru');
            $table->renameColumn('reason', 'alasan');
            $table->renameColumn('responded_at', 'ditanggapi_pada');

        });
    }

    public function down(): void
    {
        Schema::table('reschedule_requests', function (Blueprint $table) {

            $table->renameColumn('jadwal_lama', 'old_time');
            $table->renameColumn('jadwal_baru', 'new_time');
            $table->renameColumn('alasan', 'reason');
            $table->renameColumn('ditanggapi_pada', 'responded_at');

        });
    }
};
