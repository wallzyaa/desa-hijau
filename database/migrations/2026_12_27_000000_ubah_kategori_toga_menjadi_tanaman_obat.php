<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti nama kategori lama "TOGA" menjadi "Tanaman Obat".
     */
    public function up(): void
    {
        DB::table('plants')
            ->where('kategori', 'TOGA')
            ->update(['kategori' => 'Tanaman Obat']);
    }

    public function down(): void
    {
        DB::table('plants')
            ->where('kategori', 'Tanaman Obat')
            ->update(['kategori' => 'TOGA']);
    }
};
