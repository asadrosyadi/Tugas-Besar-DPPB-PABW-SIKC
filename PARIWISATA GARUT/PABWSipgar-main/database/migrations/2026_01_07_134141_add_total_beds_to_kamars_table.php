<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('kamars', function (Blueprint $table) {
        $table->integer('total_beds')->after('price_per_night');
    });
}

public function down()
{
    Schema::table('kamars', function (Blueprint $table) {
        $table->dropColumn('total_beds');
    });
}

};
