<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_fotos', function (Blueprint $table) {
            $table->string('ikon', 50)->nullable()->default('tunas')->after('kunci');
            $table->unsignedInteger('urutan')->default(0)->after('ikon');
        });
    }

    public function down(): void
    {
        Schema::table('program_fotos', function (Blueprint $table) {
            $table->dropColumn(['ikon', 'urutan']);
        });
    }
};
