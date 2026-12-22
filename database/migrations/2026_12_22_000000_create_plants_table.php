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
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tanaman');
            $table->string('slug')->unique();
            $table->string('nama_ilmiah')->nullable();
            $table->string('kategori')->index(); // Sayuran | Bunga | TOGA
            $table->text('deskripsi')->nullable();
            $table->text('ciri_ciri')->nullable();
            $table->string('bagian_dimanfaatkan')->nullable();
            $table->text('manfaat')->nullable();
            $table->text('cara_tanam')->nullable();
            $table->text('perawatan')->nullable();
            $table->string('estimasi_panen')->nullable();
            $table->string('status')->default('Belum ditanam')->index(); // Belum ditanam | Sudah ditanam
            $table->string('foto_url')->nullable();
            $table->string('link_bibit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
