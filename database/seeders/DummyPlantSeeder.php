<?php

namespace Database\Seeders;

use App\Models\Plant;
use Illuminate\Database\Seeder;

class DummyPlantSeeder extends Seeder
{
    /**
     * Data dummy untuk uji tampilan di lingkungan lokal. TIDAK boleh ikut
     * ke produksi: DatabaseSeeder hanya memanggil seeder ini di environment local.
     */
    public function run(): void
    {
        $plants = [
            [
                'nama_tanaman' => '[DUMMY] Bayam Hijau',
                'slug' => 'dummy-bayam-hijau',
                'nama_ilmiah' => '[DUMMY] Amaranthus spp.',
                'kategori' => 'Sayuran',
                'deskripsi' => 'Data dummy untuk uji tampilan. Bukan data tanaman asli.',
                'ciri_ciri' => 'Data dummy: daun lebar, batang lunak.',
                'bagian_dimanfaatkan' => 'Daun',
                'manfaat' => 'Data dummy: bahan sayur.',
                'cara_tanam' => 'Data dummy: sebar benih di bedengan.',
                'perawatan' => 'Data dummy: siram rutin.',
                'estimasi_panen' => 'Data dummy: 25-30 hari',
                'status' => 'Belum ditanam',
                'foto_url' => null,
                'link_bibit' => null,
            ],
            [
                'nama_tanaman' => '[DUMMY] Mawar Merah',
                'slug' => 'dummy-mawar-merah',
                'nama_ilmiah' => '[DUMMY] Rosa spp.',
                'kategori' => 'Bunga',
                'deskripsi' => 'Data dummy untuk uji tampilan. Bukan data tanaman asli.',
                'ciri_ciri' => 'Data dummy: bunga berduri, kelopak bertingkat.',
                'bagian_dimanfaatkan' => 'Bunga',
                'manfaat' => 'Data dummy: tanaman hias.',
                'cara_tanam' => 'Data dummy: stek batang.',
                'perawatan' => 'Data dummy: sinar matahari cukup.',
                'estimasi_panen' => 'Data dummy: 2-3 bulan',
                'status' => 'Sudah ditanam',
                'foto_url' => null,
                'link_bibit' => null,
            ],
        ];

        foreach ($plants as $plant) {
            Plant::updateOrCreate(['slug' => $plant['slug']], $plant);
        }
    }
}
