<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();

            // Informasi Penilai
            $table->string('penilai_nama');
            $table->string('penilai_nip')->nullable();
            $table->date('tanggal_penilaian');

            // Kriteria 1-3: UML (15 poin)
            $table->integer('kriteria_1')->default(0); // 0-5
            $table->text('kriteria_1_catatan')->nullable();

            $table->integer('kriteria_2')->default(0); // 0-5
            $table->text('kriteria_2_catatan')->nullable();

            $table->integer('kriteria_3')->default(0); // 0-5
            $table->text('kriteria_3_catatan')->nullable();

            // Kriteria 4-5: Implementasi (20 poin)
            $table->integer('kriteria_4')->default(0); // 0-10
            $table->text('kriteria_4_catatan')->nullable();

            $table->integer('kriteria_5')->default(0); // 0-10
            $table->text('kriteria_5_catatan')->nullable();

            // Kriteria 6-10: Teknis & Arsitektur (50 poin)
            $table->integer('kriteria_6')->default(0); // 0-10
            $table->text('kriteria_6_catatan')->nullable();

            $table->integer('kriteria_7')->default(0); // 0-10
            $table->text('kriteria_7_catatan')->nullable();

            $table->integer('kriteria_8')->default(0); // 0-10
            $table->text('kriteria_8_catatan')->nullable();

            $table->integer('kriteria_9')->default(0); // 0-10
            $table->text('kriteria_9_catatan')->nullable();

            $table->integer('kriteria_10')->default(0); // 0-10
            $table->text('kriteria_10_catatan')->nullable();

            // Kriteria 11: Integrasi Materi Tambahan (15 poin)
            $table->integer('kriteria_11')->default(0); // 0-15
            $table->text('kriteria_11_catatan')->nullable();

            // Ringkasan
            $table->integer('total_nilai')->default(0);
            $table->decimal('nilai_bobot', 8, 2)->default(0);
            $table->text('kesimpulan')->nullable();

            // Timestamps
            $table->timestamps();

            // Indices
            $table->index('tanggal_penilaian');
            $table->index('penilai_nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
