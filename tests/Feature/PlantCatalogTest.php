<?php

namespace Tests\Feature;

use App\Models\Plant;
use Database\Seeders\PlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dapat_dibuka(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Desa Hijau Sukajaya')
            ->assertSee('Jelajahi kategori')
            ->assertSee('Tanaman unggulan')
            ->assertSee('Belum ada tanaman untuk ditampilkan.')
            ->assertSee('Lihat katalog tanaman');
    }

    public function test_beranda_menampilkan_tanaman_unggulan_dari_database(): void
    {
        $this->seed(PlantSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe');
    }

    public function test_daftar_tanaman_menampilkan_data_dari_database(): void
    {
        $this->seed(\Database\Seeders\PlantSeeder::class);
        $this->seed(\Database\Seeders\DummyPlantSeeder::class);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe')
            ->assertSee('[DUMMY] Mawar Merah')
            ->assertSee('3 tanaman ditemukan');
    }

    public function test_daftar_tanaman_kosong_tidak_error(): void
    {
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan');
    }

    public function test_detail_tanaman_memakai_slug(): void
    {
        $this->seed(PlantSeeder::class);

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe')
            ->assertSee('Rimpang')
            ->assertSee('8-10 bulan')
            ->assertSee('Belum ditanam');
    }

    public function test_detail_tanaman_mengembalikan_404_untuk_slug_yang_tidak_ada(): void
    {
        $this->get('/tanaman/slug-tidak-ada')->assertNotFound();
    }

    public function test_slug_dibuat_otomatis_dan_unik(): void
    {
        $pertama = Plant::create(['nama_tanaman' => 'Jahe Merah', 'kategori' => 'TOGA']);
        $kedua = Plant::create(['nama_tanaman' => 'Jahe Merah', 'kategori' => 'TOGA']);

        $this->assertSame('jahe-merah', $pertama->slug);
        $this->assertSame('jahe-merah-2', $kedua->slug);
    }

    public function test_foto_tidak_ada_memakai_gambar_placeholder(): void
    {
        $plant = Plant::create([
            'nama_tanaman' => 'Contoh',
            'kategori' => 'TOGA',
            'foto_url' => 'url-foto-jahe.jpg',
        ]);

        $this->assertStringEndsWith('images/placeholder-tanaman.svg', $plant->foto_src);

        $this->get('/tanaman/'.$plant->slug)
            ->assertOk()
            ->assertSee('images/placeholder-tanaman.svg', false);
    }

    public function test_foto_berupa_url_penuh_dipakai_apa_adanya(): void
    {
        $plant = Plant::create([
            'nama_tanaman' => 'Contoh URL',
            'kategori' => 'Bunga',
            'foto_url' => 'https://contoh.test/foto.jpg',
        ]);

        $this->assertSame('https://contoh.test/foto.jpg', $plant->foto_src);
    }

    public function test_perintah_import_csv_menambah_data_dan_melewati_duplikat(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'plants').'.csv';

        file_put_contents($path, implode("\n", [
            'id,nama_tanaman,nama_ilmiah,kategori,deskripsi,ciri_ciri,bagian_dimanfaatkan,manfaat,cara_tanam,perawatan,estimasi_panen,status,foto_url,link_bibit',
            '1,Jahe,Zingiber officinale Roscoe,TOGA,Deskripsi jahe,Ciri jahe,Rimpang,Manfaat jahe,Cara tanam jahe,Perawatan jahe,8-10 bulan,Belum ditanam,url-foto-jahe.jpg,https://example.com/jahe',
            '2,Kenanga,Cananga odorata,Bunga,Deskripsi kenanga,Ciri kenanga,Bunga,Manfaat kenanga,Cara tanam kenanga,Perawatan kenanga,1 tahun,Sudah ditanam,,',
            '3,Tanaman Aneh,,Buah,,,Biji,,,,,,',
        ]));

        $this->artisan('plants:import', ['path' => $path])
            ->expectsOutputToContain('2 ditambahkan')
            ->assertSuccessful();

        $this->assertDatabaseHas('plants', ['slug' => 'jahe', 'kategori' => 'TOGA', 'status' => 'Belum ditanam']);
        $this->assertDatabaseHas('plants', ['slug' => 'kenanga', 'kategori' => 'Bunga', 'status' => 'Sudah ditanam']);
        $this->assertDatabaseCount('plants', 2);

        // Jalankan lagi: data yang sudah ada harus dilewati.
        $this->artisan('plants:import', ['path' => $path])
            ->expectsOutputToContain('0 ditambahkan')
            ->expectsOutputToContain('2 dilewati')
            ->assertSuccessful();

        $this->assertDatabaseCount('plants', 2);

        @unlink($path);
    }
}
