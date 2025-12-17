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
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('judul');              // nama prestasi
            $table->string('kategori');           // siswa / sekolah
            $table->string('tingkat')->nullable(); // kecamatan, kota, provinsi, nasional
            $table->string('tahun')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();   // opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
