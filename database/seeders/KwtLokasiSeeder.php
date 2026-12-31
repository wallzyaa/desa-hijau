<?php

namespace Database\Seeders;

use App\Models\KwtLokasi;
use Illuminate\Database\Seeder;

class KwtLokasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'KWT Melati',
                'deskripsi' => 'Lahan budidaya sayuran daun, cabai, dan tanaman obat keluarga yang dikelola warga bersama.',
                'lokasi_label' => 'Desa Sukajaya',
                'maps_url' => null,
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'nama' => 'KWT Rosella',
                'deskripsi' => 'Kebun percontohan tanaman herbal, bunga rosella, dan pemanfaatan pekarangan produktif.',
                'lokasi_label' => 'Desa Sukajaya',
                'maps_url' => null,
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'nama' => 'KWT Dahlia',
                'deskripsi' => 'Area penanaman tanaman hias, sayuran organik, serta edukasi berkebun bagi masyarakat desa.',
                'lokasi_label' => 'Desa Sukajaya',
                'maps_url' => null,
                'urutan' => 3,
                'aktif' => true,
            ],
        ];

        foreach ($data as $item) {
            KwtLokasi::firstOrCreate(
                ['nama' => $item['nama']],
                $item,
            );
        }
    }
}
