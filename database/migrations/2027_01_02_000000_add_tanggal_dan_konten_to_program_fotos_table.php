<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_fotos', function (Blueprint $table) {
            $table->date('tanggal_kegiatan')->nullable()->after('penulis');
            $table->json('konten')->nullable()->after('penjelasan');
        });
    }

    public function down(): void
    {
        Schema::table('program_fotos', function (Blueprint $table) {
            $table->dropColumn(['tanggal_kegiatan', 'konten']);
        });
    }
};
