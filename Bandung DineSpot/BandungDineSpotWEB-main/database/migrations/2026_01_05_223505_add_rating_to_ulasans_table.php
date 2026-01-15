<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // rating sudah ada di database
        // migration ini dinetralkan agar tidak error
    }

    public function down(): void
    {
        // tidak melakukan apa-apa
    }
};

