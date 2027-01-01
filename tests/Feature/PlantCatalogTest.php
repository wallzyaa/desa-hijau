<?php

namespace Tests\Feature;

use App\Models\Plant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function buatJahe(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Jahe',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
            'kategori' => 'Tanaman Obat',
            'deskripsi' => 'Tanaman rimpang aromatik.',
            'ciri_ciri' => 'Daun panjang, batang semu, dan rimpang beraroma khas.',
            'bagian_dimanfaatkan' => 'Rimpang',
            'manfaat' => 'Digunakan sebagai bumbu dan minuman tradisional.',
            'cara_tanam' => 'Menggunakan potongan rimpang yang memiliki mata tunas.',
            'perawatan' => 'Media gembur, lembap, dan tidak tergenang.',
            'estimasi_panen' => '8-10 bulan',
            'status' => 'Belum ditanam',
            'foto_url' => 'url-foto-jahe.jpg',
            'link_bibit' => 'https://shopee.co.id/search?keyword=bibit%20jahe',
        ], $override));
    }

    public function test_beranda_dapat_dibuka(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Desa Hijau Sukajaya')
            ->assertDontSee('Jelajahi kategori')
            ->assertSee('Tanaman unggulan')
            ->assertSee('Belum ada tanaman untuk ditampilkan.')
            ->assertSee('Lihat katalog tanaman');
    }

    public function test_beranda_menampilkan_tanaman_unggulan_dari_database(): void
    {
        $this->buatJahe();

        $this->get('/')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe');
    }

    public function test_daftar_tanaman_menampilkan_data_dari_database(): void
    {
        $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Bayam Hijau', 'kategori' => 'Sayuran']);
        Plant::create(['nama_tanaman' => 'Mawar Merah', 'kategori' => 'Bunga']);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe')
            ->assertSee('Bayam Hijau')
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
        $this->buatJahe();

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('Zingiber officinale Roscoe')
            ->assertSee('Rimpang')
            ->assertSee('Belum ditanam')
            ->assertDontSee('>Estimasi panen<', false)
            ->assertDontSee('Beli bibit');
    }

    public function test_detail_tanaman_mengembalikan_404_untuk_slug_yang_tidak_ada(): void
    {
        $this->get('/tanaman/slug-tidak-ada')->assertNotFound();
    }

    public function test_slug_dibuat_otomatis_dan_unik(): void
    {
        $pertama = Plant::create(['nama_tanaman' => 'Jahe Merah', 'kategori' => 'Tanaman Obat']);
        $kedua = Plant::create(['nama_tanaman' => 'Jahe Merah', 'kategori' => 'Tanaman Obat']);

        $this->assertSame('jahe-merah', $pertama->slug);
        $this->assertSame('jahe-merah-2', $kedua->slug);
    }

    public function test_foto_tidak_ada_memakai_gambar_placeholder(): void
    {
        $plant = Plant::create([
            'nama_tanaman' => 'Contoh',
            'kategori' => 'Tanaman Obat',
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
}
