<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    /**
     * Seeder untuk produksi: hanya data asli, tanpa data dummy.
     * Jalankan dengan: php artisan db:seed --class=ProductionSeeder --force
     */
    public function run(): void
    {
        $this->call(PlantSeeder::class);
    }
}
