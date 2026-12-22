<?php

namespace Database\Seeders;

use App\Models\Plant;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    /**
     * Data contoh asli dari divisi acara (Jahe). Aman dijalankan di semua
     * environment, termasuk produksi. Data 27 tanaman diimpor lewat
     * `php artisan plants:import docs/template-tanaman.csv` setelah diisi.
     */
    public function run(): void
    {
        Plant::updateOrCreate(
            ['slug' => 'jahe'],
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
        );
    }
}
