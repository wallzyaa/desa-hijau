<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Data dummy hanya diisi di environment local. Di produksi cukup data
     * contoh asli (PlantSeeder) atau gunakan ProductionSeeder.
     */
    public function run(): void
    {
        $this->call(PlantSeeder::class);

        if (app()->environment('local')) {
            $this->call(DummyPlantSeeder::class);
        }
    }
}
