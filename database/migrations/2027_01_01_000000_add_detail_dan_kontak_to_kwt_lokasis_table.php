<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('nama');
            $table->text('penjelasan')->nullable()->after('deskripsi');
            $table->string('narahubung_nama')->nullable()->after('maps_url');
            $table->string('whatsapp')->nullable()->after('narahubung_nama');
        });

        $terpakai = [];
        $baris = DB::table('kwt_lokasis')->orderBy('id')->get(['id', 'nama', 'slug']);

        foreach ($baris as $item) {
            if (filled($item->slug)) {
                $terpakai[] = $item->slug;

                continue;
            }

            $dasar = Str::slug((string) $item->nama) ?: 'kwt';
            $kandidat = $dasar;
            $i = 2;

            while (in_array($kandidat, $terpakai, true)) {
                $kandidat = "{$dasar}-{$i}";
                $i++;
            }

            $terpakai[] = $kandidat;
            DB::table('kwt_lokasis')->where('id', $item->id)->update(['slug' => $kandidat]);
        }

        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kwt_lokasis', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'penjelasan', 'narahubung_nama', 'whatsapp']);
        });
    }
};
