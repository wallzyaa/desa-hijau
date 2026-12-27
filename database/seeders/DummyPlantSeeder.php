<?php

namespace Database\Seeders;

use App\Models\Plant;
use App\Support\PlantImporter;
use Illuminate\Database\Seeder;

class DummyPlantSeeder extends Seeder
{
    /**
     * Data CONTOH dari divisi acara — hasil AI, BELUM diverifikasi, HANYA
     * untuk pengembangan lokal (bukan data resmi). Sumber:
     * database/seeders/data/dummy-plants.csv (27 tanaman), ditambah 2 baris
     * "[DUMMY]" untuk kategori Buah dan Lainnya agar semua kategori bisa diuji.
     *
     * Idempotent: kunci slug/nama, aman dijalankan berulang.
     */
    public function run(): void
    {
        $importer = app(PlantImporter::class);

        // Hapus dummy lama dari versi sebelumnya kalau masih ada.
        Plant::whereIn('slug', ['dummy-bayam-hijau', 'dummy-mawar-merah'])->delete();

        $importer->import(database_path('seeders/data/dummy-plants.csv'));

        $tambahan = [
            [
                'nama_tanaman' => '[DUMMY] Buah Contoh',
                'slug' => 'dummy-buah-contoh',
                'nama_ilmiah' => '[DUMMY] Buah contoh',
                'kategori' => 'Buah',
                'deskripsi' => 'Data dummy untuk uji tampilan kategori Buah. Bukan data tanaman asli.',
                'status' => Plant::STATUS_BELUM,
            ],
            [
                'nama_tanaman' => '[DUMMY] Tanaman Lainnya',
                'slug' => 'dummy-tanaman-lainnya',
                'nama_ilmiah' => '[DUMMY] Tanaman lainnya',
                'kategori' => 'Lainnya',
                'deskripsi' => 'Data dummy untuk uji tampilan kategori Lainnya. Bukan data tanaman asli.',
                'status' => Plant::STATUS_BELUM,
            ],
        ];

        foreach ($tambahan as $data) {
            Plant::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // Tandai 4 tanaman sebagai sudah ditanam supaya beranda & filter teruji
        // dengan data yang realistis.
        Plant::whereIn('nama_tanaman', ['Cabai Rawit', 'Bayam Hijau', 'Bunga Matahari', 'Jahe'])
            ->update(['status' => Plant::STATUS_SUDAH]);
    }
}
