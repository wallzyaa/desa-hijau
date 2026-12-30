<?php

namespace App\Support;

use App\Models\Plant;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Logika impor data tanaman dari CSV. Dipakai bersama oleh perintah
 * `php artisan plants:import` dan seeder (DummyPlantSeeder).
 */
class PlantImporter
{
    /**
     * Alias nama kolom CSV (format divisi acara) -> nama kolom tabel plants.
     */
    public const ALIAS_KOLOM = [
        'manfaat_kegunaan' => 'manfaat',
        'estimasi_panen_atau_berbunga' => 'estimasi_panen',
        'status_penanaman' => 'status',
        'link_pencarian_bibit' => 'link_bibit',
        'url_foto' => 'foto_url',
        'family' => 'famili',
        'famili_botani' => 'famili',
    ];

    /**
     * Kolom yang disimpan. Kolom lain di CSV (mis. bentuk_bibit_disarankan,
     * kata_kunci_foto) diabaikan tanpa error.
     */
    private const KOLOM = [
        'nama_tanaman', 'nama_ilmiah', 'nama_lokal', 'nama_lain', 'sinonim',
        'kategori', 'famili', 'kerajaan', 'divisi', 'kelas', 'ordo',
        'deskripsi', 'ciri_ciri', 'bagian_dimanfaatkan', 'manfaat',
        'syarat_tumbuh', 'cara_tanam', 'perawatan', 'estimasi_panen', 'masa_panen',
        'hama_penyakit', 'catatan_hama_penyakit', 'tips_budidaya', 'catatan',
        'status', 'foto_url', 'link_bibit',
    ];

    /**
     * Impor CSV ke tabel plants.
     *
     * Tanpa $update: data dengan nama/slug yang sudah ada dilewati (idempotent).
     * Dengan $update: data yang sudah ada diperbarui kolomnya dari CSV (slug tetap).
     * Baris dengan kategori tidak dikenal dilaporkan sebagai tidak valid dan tidak diimpor.
     *
     * @return array{ditambah: int, diperbarui: int, dilewati: int, tidak_valid: list<string>}
     *
     * @throws RuntimeException kalau file tidak ada, kosong, atau tanpa kolom nama_tanaman
     */
    public function import(string $path, bool $update = false): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("File CSV tidak ditemukan: {$path}");
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("File CSV tidak bisa dibuka: {$path}");
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            fclose($handle);

            throw new RuntimeException('File CSV kosong.');
        }

        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);
        $header = array_map(fn ($h) => self::ALIAS_KOLOM[$h] ?? $h, $header);

        if (! in_array('nama_tanaman', $header, true)) {
            fclose($handle);

            throw new RuntimeException('Kolom "nama_tanaman" tidak ada di baris header CSV.');
        }

        $ditambah = 0;
        $diperbarui = 0;
        $dilewati = 0;
        $tidakValid = [];
        $baris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;

            if ($row === [null] || implode('', array_map('trim', $row)) === '') {
                continue;
            }

            $data = [];

            foreach ($header as $i => $kolom) {
                $data[$kolom] = isset($row[$i]) ? $this->bersihkanNilai((string) $row[$i]) : null;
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

            $slugDasar = Str::slug($nama) ?: 'tanaman';
            $ada = Plant::where('slug', $slugDasar)->orWhere('nama_tanaman', $nama)->first();

            if ($ada !== null) {
                if (! $update) {
                    $dilewati++;

                    continue;
                }

                $atribut = $this->atributDariBaris($data, $nama, $kategori);

                // Slug tidak diubah; foto yang sudah diunggah admin tidak ditimpa nilai kosong.
                unset($atribut['slug']);

                if (blank($atribut['foto_url'] ?? null)) {
                    unset($atribut['foto_url']);
                }

                $ada->fill($atribut);
                $ada->save();
                $diperbarui++;

                continue;
            }

            $atribut = $this->atributDariBaris($data, $nama, $kategori);
            $atribut['slug'] = Plant::uniqueSlug($nama);

            Plant::create($atribut);
            $ditambah++;
        }

        fclose($handle);

        return [
            'ditambah' => $ditambah,
            'diperbarui' => $diperbarui,
            'dilewati' => $dilewati,
            'tidak_valid' => $tidakValid,
        ];
    }

    /**
     * Susun atribut model dari satu baris CSV.
     *
     * @param  array<string, string|null>  $data
     * @return array<string, string|null>
     */
    private function atributDariBaris(array $data, string $nama, string $kategori): array
    {
        $atribut = [
            'nama_tanaman' => $nama,
            'kategori' => $kategori,
            'status' => $this->normalisasiStatus($data['status'] ?? null),
        ];

        foreach (self::KOLOM as $kolom) {
            if (in_array($kolom, ['nama_tanaman', 'kategori', 'status'], true)) {
                continue;
            }

            if (! array_key_exists($kolom, $data)) {
                continue;
            }

            $nilai = $data[$kolom];
            $atribut[$kolom] = $nilai === null || $nilai === '' ? null : $nilai;
        }

        return $atribut;
    }

    /**
     * Normalisasi nilai sel: buang BOM, seragamkan baris baru (LF), buang spasi/baris kosong di ujung.
     * Baris baru di tengah teks (bidang multi-baris) dipertahankan.
     */
    private function bersihkanNilai(string $nilai): string
    {
        $nilai = preg_replace('/^\xEF\xBB\xBF/', '', $nilai);
        $nilai = str_replace(["\r\n", "\r"], "\n", (string) $nilai);

        return trim($nilai);
    }

    private function normalisasiKategori(?string $nilai): ?string
    {
        $kunci = strtolower(trim((string) $nilai));

        return match ($kunci) {
            'sayuran' => 'Sayuran',
            'buah' => 'Buah',
            'bunga' => 'Bunga',
            'tanaman obat', 'toga' => 'Tanaman Obat',
            'lainnya' => 'Lainnya',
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
