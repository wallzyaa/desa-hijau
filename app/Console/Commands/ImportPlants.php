<?php

namespace App\Console\Commands;

use App\Support\PlantImporter;
use Illuminate\Console\Command;
use RuntimeException;

class ImportPlants extends Command
{
    protected $signature = 'plants:import {path : Path ke file CSV data tanaman}';

    protected $description = 'Impor data tanaman dari file CSV (kolom sesuai struktur tabel plants atau format divisi acara)';

    public function handle(PlantImporter $importer): int
    {
        try {
            $hasil = $importer->import($this->argument('path'));
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Selesai: %d ditambahkan, %d dilewati (sudah ada), %d tidak valid.',
            $hasil['ditambah'],
            $hasil['dilewati'],
            count($hasil['tidak_valid']),
        ));

        foreach ($hasil['tidak_valid'] as $pesan) {
            $this->warn(' - '.$pesan);
        }

        return self::SUCCESS;
    }
}
