<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Support\PlantImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantImportTest extends TestCase
{
    use RefreshDatabase;

    private function tulisCsv(string $isi, bool $denganBom = true): string
    {
        $path = tempnam(sys_get_temp_dir(), 'plants').'.csv';
        file_put_contents($path, ($denganBom ? "\xEF\xBB\xBF" : '').$isi);

        return $path;
    }

    private function csvAcara(): string
    {
        $header = 'id,nama_tanaman,nama_ilmiah,kategori,deskripsi,ciri_ciri,bagian_dimanfaatkan,manfaat_kegunaan,cara_tanam,perawatan,estimasi_panen_atau_berbunga,bentuk_bibit_disarankan,status_penanaman,link_pencarian_bibit,kata_kunci_foto,url_foto';

        $baris = [
            '1,Jahe,Zingiber officinale Roscoe,TOGA,"Deskripsi jahe","Ciri jahe",Rimpang,Manfaat jahe,"Cara tanam jahe'."\n".'baris kedua",Perawatan jahe,8-10 bulan,Bibit siap tanam,Belum ditanam,https://contoh.test/jahe,kata kunci jahe,https://contoh.test/foto-jahe.jpg',
            '2,Cabai Rawit,Capsicum frutescens L.,Sayuran,Deskripsi cabai,Ciri cabai,Buah,Manfaat cabai,Cara tanam cabai,Perawatan cabai,90 hari,Benih,Sudah ditanam,https://contoh.test/cabai,,',
            '3,Kenanga,Cananga odorata,Bunga,Deskripsi kenanga,Ciri kenanga,Bunga,Manfaat kenanga,Cara tanam kenanga,Perawatan kenanga,1 tahun,Benih,Belum ditanam,,,',
            '4,Tanaman Aneh,,Buah Misterius,,,Biji,,,,,,,,',
        ];

        return $header."\n".implode("\n", $baris)."\n";
    }

    public function test_impor_csv_ber_bom_dengan_alias_kolom_dan_teks_multibaris(): void
    {
        $path = $this->tulisCsv($this->csvAcara());

        $this->artisan('plants:import', ['path' => $path])
            ->expectsOutputToContain('3 ditambahkan')
            ->expectsOutputToContain('1 tidak valid')
            ->assertSuccessful();

        $this->assertDatabaseHas('plants', [
            'slug' => 'jahe',
            'nama_tanaman' => 'Jahe',
            'kategori' => 'Tanaman Obat',
            'manfaat' => 'Manfaat jahe',
            'estimasi_panen' => '8-10 bulan',
            'status' => 'Belum ditanam',
            'link_bibit' => 'https://contoh.test/jahe',
            'foto_url' => 'https://contoh.test/foto-jahe.jpg',
            'cara_tanam' => "Cara tanam jahe\nbaris kedua",
        ]);

        $this->assertDatabaseHas('plants', [
            'slug' => 'cabai-rawit',
            'kategori' => 'Sayuran',
            'status' => 'Sudah ditanam',
            'foto_url' => null,
        ]);

        $this->assertDatabaseHas('plants', ['slug' => 'kenanga', 'kategori' => 'Bunga']);

        // Kategori tidak dikenal dilaporkan, tidak diimpor.
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => 'Tanaman Aneh']);
        $this->assertDatabaseCount('plants', 3);

        // Jalankan lagi: idempotent, data yang sudah ada dilewati.
        $this->artisan('plants:import', ['path' => $path])
            ->expectsOutputToContain('0 ditambahkan')
            ->expectsOutputToContain('3 dilewati')
            ->assertSuccessful();

        $this->assertDatabaseCount('plants', 3);

        @unlink($path);
    }

    public function test_semua_ejaan_kategori_tanaman_obat_diterima(): void
    {
        $header = 'nama_tanaman,kategori';
        $csv = $header."\nA,toga\nB,TOGA\nC,Tanaman Obat\nD,tanaman obat\n";

        $path = $this->tulisCsv($csv);

        $hasil = app(PlantImporter::class)->import($path);

        $this->assertSame(4, $hasil['ditambah']);
        $this->assertSame([], $hasil['tidak_valid']);

        foreach (['A', 'B', 'C', 'D'] as $nama) {
            $this->assertDatabaseHas('plants', ['nama_tanaman' => $nama, 'kategori' => 'Tanaman Obat']);
        }

        @unlink($path);
    }

    public function test_url_foto_kosong_berarti_placeholder_dan_kolom_asing_diabaikan(): void
    {
        $header = 'nama_tanaman,kategori,url_foto,bentuk_bibit_disarankan,kata_kunci_foto';
        $csv = $header."\nBayam Hijau,Sayuran,,Benih,daun bayam\n";

        $path = $this->tulisCsv($csv);

        $this->artisan('plants:import', ['path' => $path])->assertSuccessful();

        $plant = Plant::where('slug', 'bayam-hijau')->firstOrFail();

        $this->assertNull($plant->foto_url);
        $this->assertStringEndsWith('images/placeholder-tanaman.svg', $plant->foto_src);

        // Kolom yang diabaikan tidak ikut tersimpan / tampil.
        $this->get('/tanaman/'.$plant->slug)
            ->assertOk()
            ->assertDontSee('daun bayam')
            ->assertDontSee('Benih');

        @unlink($path);
    }

    public function test_file_tidak_ada_menghasilkan_pesan_error(): void
    {
        $this->artisan('plants:import', ['path' => '/tidak/ada/file.csv'])
            ->expectsOutputToContain('tidak ditemukan')
            ->assertFailed();
    }
}
