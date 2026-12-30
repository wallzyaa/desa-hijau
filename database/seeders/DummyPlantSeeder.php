<?php

namespace Database\Seeders;

use App\Models\Plant;
use App\Support\PlantImporter;
use Illuminate\Database\Seeder;

class DummyPlantSeeder extends Seeder
{
    /**
     * Data lokal 11 tanaman Desa Hijau Sukajaya (data final tim):
     * database/seeders/data/tanaman-desa-hijau.csv.
     *
     * Seeder ini HANYA untuk pengembangan lokal. Di produksi data diisi lewat
     * panel admin (/admin) atau `php artisan plants:import`.
     *
     * Idempotent: kunci slug/nama, aman dijalankan berulang.
     */
    public function run(): void
    {
        $importer = app(PlantImporter::class);

        // Bersihkan sisa data dummy lama (CSV contoh divisi acara) kalau masih ada di DB lokal.
        Plant::whereIn('slug', [
            'cabai-keriting', 'cabai-rawit', 'terong-ungu', 'tomat', 'kangkung', 'bayam-hijau',
            'sawi-hijau-caisim', 'pakcoy', 'kacang-panjang', 'mentimun', 'bunga-matahari', 'zinnia',
            'marigold', 'cosmos', 'vinca-tapak-dara', 'celosia-jengger-ayam', 'sutra-bombay-portulaca',
            'jahe', 'kunyit', 'kencur', 'lidah-buaya', 'serai-dapur', 'lengkuas', 'kumis-kucing',
            'pandan-wangi', 'daun-sirih', 'sambiloto', 'dummy-buah-contoh', 'dummy-tanaman-lainnya',
        ])->delete();

        $importer->import(database_path('seeders/data/tanaman-desa-hijau.csv'));

        // Hanya untuk uji lokal: tandai beberapa tanaman "Sudah ditanam" supaya beranda
        // (tanaman unggulan) dan filter status bisa diuji. Bukan bagian dari data CSV.
        Plant::whereIn('nama_tanaman', ['Terong Ungu', 'Tomat', 'Cabai Rawit', 'Jahe Emprit'])
            ->update(['status' => Plant::STATUS_SUDAH]);
    }
}
