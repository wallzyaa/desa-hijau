<?php

namespace Database\Seeders;

use App\Models\Plant;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    /**
     * Data awal: 1 contoh asli dari divisi acara (Jahe) + 2 data dummy
     * untuk menguji tampilan. Data 27 tanaman asli diimpor lewat
     * `php artisan plants:import {path-csv}` setelah CSV tersedia.
     */
    public function run(): void
    {
        $plants = [
            [
                'nama_tanaman' => 'Jahe',
                'slug' => 'jahe',
                'nama_ilmiah' => 'Zingiber officinale Roscoe',
                'kategori' => 'TOGA',
                'deskripsi' => 'Tanaman rimpang aromatik yang digunakan sebagai bumbu dan bahan minuman tradisional.',
                'ciri_ciri' => 'Daun panjang, batang semu, dan rimpang beraroma khas.',
                'bagian_dimanfaatkan' => 'Rimpang',
                'manfaat' => 'Digunakan sebagai bumbu dan minuman tradisional.',
                'cara_tanam' => 'Menggunakan potongan rimpang yang memiliki mata tunas.',
                'perawatan' => 'Media gembur, lembap, dan tidak tergenang.',
                'estimasi_panen' => '8-10 bulan',
                'status' => 'Belum ditanam',
                'foto_url' => 'url-foto-jahe.jpg',
                'link_bibit' => 'https://shopee.co.id/search?keyword=bibit%20jahe',
            ],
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
