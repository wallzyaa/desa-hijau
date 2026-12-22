<?php

namespace App\Console\Commands;

use App\Models\Plant;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportPlants extends Command
{
    protected $signature = 'plants:import {path : Path ke file CSV data tanaman}';

    protected $description = 'Impor data tanaman dari file CSV (kolom sesuai struktur tabel plants)';

    /**
     * Kolom yang dibaca dari CSV. Kolom lain (mis. id) diabaikan.
     */
    private const KOLOM = [
        'nama_tanaman',
        'nama_ilmiah',
        'kategori',
        'deskripsi',
        'ciri_ciri',
        'bagian_dimanfaatkan',
        'manfaat',
        'cara_tanam',
        'perawatan',
        'estimasi_panen',
        'status',
        'foto_url',
        'link_bibit',
    ];

    public function handle(): int
    {
        $path = $this->argument('path');

        if (! is_file($path)) {
            $this->error("File CSV tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            $this->error("File CSV tidak bisa dibuka: {$path}");

            return self::FAILURE;
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            $this->error('File CSV kosong.');

            return self::FAILURE;
        }

        // Buang BOM UTF-8 dan spasi di nama kolom.
        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);

        if (! in_array('nama_tanaman', $header, true)) {
            $this->error('Kolom "nama_tanaman" tidak ada di baris header CSV.');
            fclose($handle);

            return self::FAILURE;
        }

        $ditambah = 0;
        $dilewati = 0;
        $tidakValid = [];
        $baris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;

            // Baris kosong total -> lewati.
            if ($row === [null] || implode('', array_map('trim', $row)) === '') {
                continue;
            }

            $data = [];

            foreach ($header as $i => $kolom) {
                $data[$kolom] = isset($row[$i]) ? trim((string) $row[$i]) : null;
            }

            $nama = $data['nama_tanaman'] ?? null;

            if (blank($nama)) {
                $tidakValid[] = "baris {$baris}: nama_tanaman kosong";

                continue;
            }

            $kategori = $this->normalisasiKategori($data['kategori'] ?? null);

            if ($kategori === null) {
                $tidakValid[] = "baris {$baris} ({$nama}): kategori tidak dikenal (".($data['kategori'] ?? 'kosong').')';

                continue;
            }

            // Data yang sudah ada (nama atau slug dasar sama) dilewati.
            $slugDasar = Str::slug($nama) ?: 'tanaman';

            if (Plant::where('slug', $slugDasar)->orWhere('nama_tanaman', $nama)->exists()) {
                $dilewati++;

                continue;
            }

            $slug = Plant::uniqueSlug($nama);

            $atribut = [
                'nama_tanaman' => $nama,
                'slug' => $slug,
                'kategori' => $kategori,
                'status' => $this->normalisasiStatus($data['status'] ?? null),
            ];

            foreach (self::KOLOM as $kolom) {
                if (in_array($kolom, ['nama_tanaman', 'kategori', 'status'], true)) {
                    continue;
                }

                $nilai = $data[$kolom] ?? null;
                $atribut[$kolom] = $nilai === '' ? null : $nilai;
            }

            Plant::create($atribut);
            $ditambah++;
        }

        fclose($handle);

        $this->info("Selesai: {$ditambah} ditambahkan, {$dilewati} dilewati (sudah ada), ".count($tidakValid).' tidak valid.');

        foreach ($tidakValid as $pesan) {
            $this->warn(' - '.$pesan);
        }

        return self::SUCCESS;
    }

    private function normalisasiKategori(?string $nilai): ?string
    {
        $kunci = strtolower(trim((string) $nilai));

        return match ($kunci) {
            'sayuran' => 'Sayuran',
            'bunga' => 'Bunga',
            'toga' => 'TOGA',
            default => null,
        };
    }

    private function normalisasiStatus(?string $nilai): string
    {
        $kunci = strtolower(trim((string) $nilai));

        return match ($kunci) {
            'sudah ditanam', 'sudah' => Plant::STATUS_SUDAH,
            'belum ditanam', 'belum' => Plant::STATUS_BELUM,
            default => Plant::STATUS_BELUM,
        };
    }
}
