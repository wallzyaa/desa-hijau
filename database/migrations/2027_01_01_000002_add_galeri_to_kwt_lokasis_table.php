<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->json('galeri')->nullable()->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->dropColumn('galeri');
        });
    }
};
