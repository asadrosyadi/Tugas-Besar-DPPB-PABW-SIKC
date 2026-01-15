<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // kolom komentar sudah ada di database
        // migration dinetralkan untuk mencegah duplicate column
    }

    public function down(): void
    {
        // tidak melakukan apa-apa
    }
};
