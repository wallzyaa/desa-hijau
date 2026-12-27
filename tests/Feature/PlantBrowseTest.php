<?php

namespace Tests\Feature;

use App\Models\Plant;
use Database\Seeders\DummyPlantSeeder;
use Database\Seeders\PlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantBrowseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PlantSeeder::class);
        $this->seed(DummyPlantSeeder::class);
    }

    public function test_pencarian_nama_tanaman(): void
    {
        $this->get('/tanaman?q=mawar')
            ->assertOk()
            ->assertSee('[DUMMY] Mawar Merah')
            ->assertDontSee('Zingiber officinale Roscoe')
            ->assertSee('1 tanaman ditemukan');
    }

    public function test_filter_kategori(): void
    {
        $this->get('/tanaman?kategori=TOGA')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertDontSee('[DUMMY] Bayam Hijau')
            ->assertDontSee('[DUMMY] Mawar Merah')
            ->assertSee('1 tanaman ditemukan');
    }

    public function test_pencarian_dan_filter_kategori_digabung(): void
    {
        $this->get('/tanaman?q=dummy&kategori=Bunga')
            ->assertOk()
            ->assertSee('[DUMMY] Mawar Merah')
            ->assertDontSee('[DUMMY] Bayam Hijau')
            ->assertDontSee('Jahe')
            ->assertSee('1 tanaman ditemukan');

        $this->get('/tanaman?q=dummy&kategori=TOGA')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan');
    }

    public function test_tombol_muat_lebih_banyak_menambah_jumlah_tampil(): void
    {
        for ($i = 1; $i <= 13; $i++) {
            Plant::create([
                'nama_tanaman' => 'Tanaman Uji '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'kategori' => 'Sayuran',
            ]);
        }

        // 16 tanaman: tampil 12, sisanya lewat "Muat lebih banyak".
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('16 tanaman ditemukan')
            ->assertSee('Tanaman Uji 01')
            ->assertDontSee('Tanaman Uji 13')
            ->assertSee('Muat lebih banyak')
            ->assertSee('batas=24', false);

        $this->get('/tanaman?batas=24')
            ->assertOk()
            ->assertSee('Tanaman Uji 13')
            ->assertDontSee('Muat lebih banyak');
    }

    public function test_muat_lebih_banyak_tidak_muncul_kalau_semua_sudah_tampil(): void
    {
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('3 tanaman ditemukan')
            ->assertDontSee('Muat lebih banyak');
    }

    public function test_empty_state_pencarian(): void
    {
        $this->get('/tanaman?q=tidakada')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan')
            ->assertDontSee('Muat lebih banyak')
            ->assertDontSee('Jahe');
    }

    public function test_detail_menyembunyikan_blok_yang_kosong(): void
    {
        $plant = Plant::create([
            'nama_tanaman' => 'Tanaman Minimal',
            'kategori' => 'TOGA',
            'deskripsi' => 'Hanya deskripsi.',
        ]);

        $this->get('/tanaman/'.$plant->slug)
            ->assertOk()
            ->assertSee('Deskripsi')
            ->assertSee('Hanya deskripsi.')
            ->assertDontSee('Manfaat')
            ->assertDontSee('Cara tanam')
            ->assertDontSee('Perawatan')
            ->assertDontSee('Ciri-ciri')
            ->assertDontSee('Bagian yang dimanfaatkan')
            ->assertDontSee('Estimasi panen')
            ->assertDontSee('Beli bibit');
    }

    public function test_detail_menampilkan_tombol_beli_bibit_dan_urutan_blok(): void
    {
        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('Beli bibit')
            ->assertSee('https://shopee.co.id/search?keyword=bibit%20jahe', false)
            ->assertSeeInOrder([
                'Deskripsi',
                'Manfaat',
                'Cara tanam',
                'Perawatan',
                'Ciri-ciri',
                'Bagian yang dimanfaatkan',
                'Estimasi panen',
                'Lihat semua tanaman',
            ]);
    }

    public function test_beranda_menampilkan_empat_unggulan_dengan_yang_sudah_ditanam_didahulukan(): void
    {
        Plant::query()->delete();

        $lama = Plant::create(['nama_tanaman' => 'A Lama', 'kategori' => 'Sayuran']);
        $lama->forceFill(['created_at' => now()->subDays(5)])->save();

        foreach (['B Baru', 'C Baru', 'D Baru'] as $i => $nama) {
            $p = Plant::create(['nama_tanaman' => $nama, 'kategori' => 'Sayuran']);
            $p->forceFill(['created_at' => now()->subDays(2)->addMinutes($i)])->save();
        }

        $tanam = Plant::create(['nama_tanaman' => 'E Sudah Tanam', 'kategori' => 'TOGA', 'status' => 'Sudah ditanam']);
        $tanam->forceFill(['created_at' => now()->subDays(10)])->save();

        $this->get('/')
            ->assertOk()
            ->assertSee('E Sudah Tanam')
            ->assertSee('B Baru')
            ->assertSee('C Baru')
            ->assertSee('D Baru')
            ->assertDontSee('A Lama');
    }

    public function test_beranda_tidak_merujuk_hero_jpg_kalau_file_tidak_ada(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('images/hero.jpg');
    }

    public function test_beranda_punya_ikon_cari_ke_katalog_dan_chip_kategori(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('fokus=1', false)
            ->assertSee('kategori=TOGA', false)
            ->assertSee('Lihat semua tanaman');
    }

    public function test_footer_menampilkan_kontak_dari_config_hanya_kalau_diisi(): void
    {
        // Kosong: tidak ada kontak yang ditampilkan.
        $this->get('/')
            ->assertOk()
            ->assertDontSee('mailto:')
            ->assertDontSee('wa.me');

        config([
            'desa_hijau.alamat' => 'Desa Sukajaya, Karawang',
            'desa_hijau.email' => 'halo@desahijau.test',
            'desa_hijau.telepon' => '08123456789',
            'desa_hijau.instagram' => 'desahijau',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Desa Sukajaya, Karawang')
            ->assertSee('halo@desahijau.test')
            ->assertSee('https://wa.me/628123456789', false)
            ->assertSee('https://instagram.com/desahijau', false);
    }

    public function test_halaman_tentang_dapat_dibuka(): void
    {
        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Tentang Desa Hijau Sukajaya');
    }
}
