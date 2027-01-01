<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('judul', 60)->nullable()->after('teks_alternatif');
            $table->string('deskripsi', 120)->nullable()->after('judul');
            $table->string('tombol_teks', 60)->nullable()->after('deskripsi');
            $table->string('tombol_link', 500)->nullable()->after('tombol_teks');
        });

        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 60)->nullable();
            $table->string('deskripsi', 120)->nullable();
            $table->string('tombol_teks', 60)->nullable();
            $table->string('tombol_link', 500)->nullable();
            $table->timestamps();
        });

        DB::table('hero_settings')->insert([
            'judul' => 'Kenali tanaman di sekitar desa kita',
            'deskripsi' => 'Kenali jenis dan status tanam tanaman di Sukajaya.',
            'tombol_teks' => 'Lihat katalog tanaman',
            'tombol_link' => '/tanaman',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_settings');

        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn(['judul', 'deskripsi', 'tombol_teks', 'tombol_link']);
        });
    }
};
