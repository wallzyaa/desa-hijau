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
        Schema::table('plants', function (Blueprint $table) {
            $table->string('nama_lokal')->nullable()->after('nama_ilmiah');
            $table->string('nama_lain')->nullable()->after('nama_lokal');
            $table->string('sinonim')->nullable()->after('nama_lain');
            $table->string('kerajaan')->nullable()->after('famili');
            $table->string('divisi')->nullable()->after('kerajaan');
            $table->string('kelas')->nullable()->after('divisi');
            $table->string('ordo')->nullable()->after('kelas');
            $table->text('syarat_tumbuh')->nullable()->after('manfaat');
            $table->text('masa_panen')->nullable()->after('estimasi_panen');
            $table->text('hama_penyakit')->nullable()->after('masa_panen');
            $table->text('catatan_hama_penyakit')->nullable()->after('hama_penyakit');
            $table->text('tips_budidaya')->nullable()->after('catatan_hama_penyakit');
            $table->text('catatan')->nullable()->after('tips_budidaya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->dropColumn([
                'nama_lokal',
                'nama_lain',
                'sinonim',
                'kerajaan',
                'divisi',
                'kelas',
                'ordo',
                'syarat_tumbuh',
                'masa_panen',
                'hama_penyakit',
                'catatan_hama_penyakit',
                'tips_budidaya',
                'catatan',
            ]);
        });
    }
};
