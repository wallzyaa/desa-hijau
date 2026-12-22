<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    /**
     * Seeder untuk produksi: sengaja kosong, tidak menambah tanaman apa pun
     * (termasuk data contoh Jahe). Data produksi diisi lewat panel admin
     * atau perintah `php artisan plants:import docs/template-tanaman.csv`.
     */
    public function run(): void
    {
        //
    }
}
