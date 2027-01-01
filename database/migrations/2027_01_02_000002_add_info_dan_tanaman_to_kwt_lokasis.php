<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->string('tahun_berdiri', 20)->nullable()->after('penjelasan');
            $table->string('jumlah_anggota', 50)->nullable()->after('tahun_berdiri');
            $table->string('ketua', 255)->nullable()->after('jumlah_anggota');
            $table->string('jadwal_kegiatan', 255)->nullable()->after('ketua');
        });

        Schema::create('kwt_lokasi_plant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kwt_lokasi_id')->constrained('kwt_lokasis')->cascadeOnDelete();
            $table->foreignId('plant_id')->constrained('plants')->cascadeOnDelete();
            $table->unique(['kwt_lokasi_id', 'plant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kwt_lokasi_plant');

        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->dropColumn(['tahun_berdiri', 'jumlah_anggota', 'ketua', 'jadwal_kegiatan']);
        });
    }
};
