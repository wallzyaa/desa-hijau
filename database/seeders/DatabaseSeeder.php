<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Data dummy (CSV contoh dari acara) HANYA diisi di environment local.
     * Di produksi jangan jalankan db:seed; data asli diisi lewat panel admin
     * (/admin) atau `php artisan plants:import`.
     */
    public function run(): void
    {
        if (app()->environment('local')) {
            $this->call(DummyPlantSeeder::class);
        }
    }
}
