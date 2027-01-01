<?php

namespace Tests\Feature;

use App\Models\Plant;
use Database\Seeders\DummyPlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantBrowseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // 11 tanaman lokal dari database/seeders/data/tanaman-desa-hijau.csv.
        $this->seed(DummyPlantSeeder::class);
    }

    public function test_pencarian_nama_tanaman(): void
    {
        $this->get('/tanaman?q=jahe')
            ->assertOk()
            ->assertSee('Jahe Emprit')
            ->assertDontSee('Kumis Kucing')
            ->assertSee('1 tanaman ditemukan');
    }

    public function test_filter_kategori_tanaman_obat(): void
    {
        $this->get('/tanaman?kategori=Tanaman%20Obat')
            ->assertOk()
            ->assertSee('Jahe Emprit')
            ->assertSee('Kencur')
            ->assertSee('Salam')
            ->assertSee('Kumis Kucing')
            ->assertDontSee('Terong Ungu')
            ->assertSee('4 tanaman ditemukan');
    }

    public function test_pencarian_dan_filter_kategori_digabung(): void
    {
        $this->get('/tanaman?q=cabai&kategori=Sayuran')
            ->assertOk()
            ->assertSee('Cabai Merah Keriting')
            ->assertSee('Cabai Rawit')
            ->assertDontSee('Bugenvil')
            ->assertSee('2 tanaman ditemukan');

        $this->get('/tanaman?q=cabai&kategori=Bunga')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan');
    }

    public function test_chip_filter_selalu_menampilkan_semua_kategori(): void
    {
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('Semua')
            ->assertSee('Sayuran')
            ->assertSee('Buah')
            ->assertSee('Bunga')
            ->assertSee('Tanaman Obat')
            ->assertSee('Lainnya')
            ->assertDontSee('Tanaman Obat (TOGA) = tanaman obat keluarga');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Jelajahi kategori')
            ->assertDontSee('/tanaman?kategori=', false);
    }

    public function test_kategori_tanpa_data_menampilkan_pesan_tidak_ditemukan(): void
    {
        // Data 11 tanaman belum memuat kategori Buah dan Lainnya.
        $this->get('/tanaman?kategori=Buah')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan');

        $this->get('/tanaman?kategori=Lainnya')
            ->assertOk()
            ->assertSee('Tanaman tidak ditemukan');
    }

    public function test_tombol_muat_lebih_banyak_menambah_jumlah_tampil(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            Plant::create([
                'nama_tanaman' => 'Tanaman Uji '.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'kategori' => 'Sayuran',
            ]);
        }

        // 11 + 30 = 41 tanaman. Halaman pertama 24 kartu.
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('41 tanaman ditemukan')
            ->assertDontSee('Tanaman Uji 16')
            ->assertSee('Muat lebih banyak')
            ->assertSee('batas=24', false);

        $this->get('/tanaman?batas=24')
            ->assertOk()
            ->assertSee('Tanaman Uji 01')
            ->assertDontSee('Tanaman Uji 16')
            ->assertSee('Muat lebih banyak')
            ->assertSee('batas=36', false);

        $this->get('/tanaman?batas=48')
            ->assertOk()
            ->assertSee('Tanaman Uji 30')
            ->assertDontSee('Muat lebih banyak');
    }

    public function test_muat_lebih_banyak_tidak_muncul_kalau_semua_sudah_tampil(): void
    {
        $this->get('/tanaman?kategori=Bunga')
            ->assertOk()
            ->assertSee('1 tanaman ditemukan')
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

    public function test_kartu_tanaman_pakai_bayangan_hitam_saat_hover_tanpa_efek_hijau(): void
    {
        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('overflow-hidden rounded-2xl border border-[#D1D9D3] bg-white shadow-sm transition-shadow duration-200 hover:shadow-[0_12px_28px_rgba(0,0,0,0.25)]', false)
            // Efek hijau saat hover dihapus.
            ->assertDontSee('hover:border-green-200', false)
            ->assertDontSee('hover:shadow-md', false)
            ->assertDontSee('group-hover:bg-green-50', false)
            ->assertDontSee('group-hover:brightness', false)
            ->assertDontSee('group-hover:opacity', false);
    }

    public function test_navbar_ada_ikon_masuk_admin_di_beranda_katalog_dan_detail(): void
    {
        $plant = Plant::firstOrFail();

        foreach (['/', '/tanaman', '/tanaman/'.$plant->slug] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('aria-label="Masuk admin"', false)
                ->assertSee('title="Masuk admin"', false)
                ->assertSee('href="'.url('/admin').'"', false);
        }

        // Ikon masuk berada setelah tombol Katalog di navbar.
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Beranda', 'Katalog', 'Masuk admin']);
    }

    public function test_navbar_beranda_dan_katalog_memakai_gaya_tautan_seragam(): void
    {
        $plant = Plant::firstOrFail();

        // Di beranda: Beranda aktif solid #14532D dengan garis bawah 2px, Katalog #1F2937 tanpa opacity.
        $homeHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('text-[#14532D] underline decoration-[#14532D] decoration-2', $homeHtml);
        $this->assertStringContainsString('text-[#1F2937]', $homeHtml);
        $this->assertStringNotContainsString('bg-green-800 px-3 text-[13px] font-semibold text-white', $homeHtml);

        // Di katalog dan detail: Katalog aktif (aria-current="page"), Beranda #1F2937.
        foreach (['/tanaman', '/tanaman/'.$plant->slug] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertMatchesRegularExpression('/href="[^"]*\/tanaman"[^>]*aria-current="page"/', $html);
            $this->assertStringContainsString('text-[#1F2937]', $html);
        }
    }

    public function test_detail_menyembunyikan_blok_yang_kosong(): void
    {
        $plant = Plant::create([
            'nama_tanaman' => 'Tanaman Minimal',
            'kategori' => 'Tanaman Obat',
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

    public function test_detail_tidak_menampilkan_tombol_beli_bibit_dan_urutan_blok_benar(): void
    {
        $denganBibit = Plant::create([
            'nama_tanaman' => 'Tanaman Berbibit',
            'kategori' => 'Sayuran',
            'link_bibit' => 'https://shopee.co.id/search?keyword=bibit%20jahe%20rimpang',
        ]);

        $this->get('/tanaman/'.$denganBibit->slug)
            ->assertOk()
            ->assertDontSee('Beli bibit')
            ->assertDontSee('https://shopee.co.id/search?keyword=bibit%20jahe%20rimpang', false);

        $this->get('/tanaman')
            ->assertOk()
            ->assertDontSee('Beli bibit')
            ->assertDontSee('https://shopee.co.id/search?keyword=bibit%20jahe%20rimpang', false);

        // Urutan blok info pada data lengkap (Terong Ungu).
        $this->get('/tanaman/terong-ungu')
            ->assertOk()
            ->assertSeeInOrder([
                'Deskripsi',
                'Manfaat',
                'Syarat tumbuh',
                'Masa panen',
                'Perawatan',
                'Hama dan penyakit',
                'Tips budidaya',
                'Bagian yang dimanfaatkan',
                'Estimasi panen',
                'Kembali ke Beranda',
            ]);
    }

    public function test_catatan_tanaman_obat_hanya_muncul_untuk_kategori_tanaman_obat(): void
    {
        $this->get('/tanaman/jahe-emprit')
            ->assertOk()
            ->assertSee('Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.');

        $this->get('/tanaman/bugenvil')
            ->assertOk()
            ->assertDontSee('Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.');
    }

    public function test_beranda_menampilkan_tiga_unggulan_dengan_yang_sudah_ditanam_didahulukan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cabai Rawit')
            ->assertSee('Jahe Emprit')
            ->assertSee('Terong Ungu')
            ->assertDontSee('Tomat')
            ->assertDontSee('Kumis Kucing')
            ->assertDontSee('Pilihan tanaman yang sudah ditanam warga.');
    }

    public function test_beranda_tidak_merujuk_hero_jpg_kalau_file_tidak_ada(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('images/hero.jpg');
    }

    public function test_navbar_punya_tautan_beranda_dan_ikon_cari(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('fokus=1', false)
            ->assertSee('Katalog')
            ->assertSee('Lihat semua tanaman');
    }

    public function test_navbar_mengambang_berbentuk_pil_dan_konten_lain_diberi_padding_atas(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('fixed inset-x-0 top-3', false)
            ->assertSee('rounded-full', false);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('pt-20', false);
    }

    public function test_badge_kategori_pastel_dan_badge_status_bergaris_dengan_titik(): void
    {
        $this->get('/tanaman?batas=48')
            ->assertOk()
            // Kategori: pil pastel per kategori yang ada datanya + fallback netral
            ->assertSee('bg-green-100 text-green-800', false)
            ->assertSee('bg-pink-100 text-pink-800', false)
            ->assertSee('bg-sky-100 text-sky-800', false)
            // Status: pil bergaris putih + titik warna, bukan latar kuning/hijau penuh
            ->assertSee('border border-green-700/40 bg-white text-green-800', false)
            ->assertSee('border border-[#9CA3AF] bg-white text-[#374151]', false)
            ->assertSee('bg-green-700', false)
            ->assertSee('bg-gray-400', false)
            ->assertDontSee('bg-amber-100', false);
    }

    public function test_footer_menampilkan_hak_cipta_dan_kredit_dari_config(): void
    {
        $tahun = date('Y');

        // Tahun mulai = tahun sekarang -> satu angka, tanpa kredit.
        config(['desa_hijau.tahun_mulai' => (int) $tahun]);

        $this->get('/')
            ->assertOk()
            ->assertSee('© '.$tahun.' Desa Hijau Sukajaya. Hak Cipta Dilindungi', false)
            ->assertDontSee('Program KKN')
            ->assertDontSee('All rights reserved');

        config([
            'desa_hijau.tahun_mulai' => 2020,
            'desa_hijau.kredit' => 'Dibuat oleh KKN UNSIKA, Kelompok 2',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('© 2020-'.$tahun.' Desa Hijau Sukajaya. Hak Cipta Dilindungi — Dibuat oleh KKN UNSIKA, Kelompok 2', false);
    }

    public function test_footer_ringkas_tanpa_tumpukan_kontak_dan_medsos(): void
    {
        config([
            'desa_hijau.alamat' => 'Kec. Sukatani, Kab. Purwakarta',
            'desa_hijau.email' => 'halo@desahijau.test',
            'desa_hijau.telepon' => '08123456789',
            'desa_hijau.instagram' => 'desahijau',
        ]);

        // Footer di beranda hanya menampilkan lokasi desa secara ringkas.
        $this->get('/')
            ->assertOk()
            ->assertSee('Kec. Sukatani, Kab. Purwakarta')
            ->assertDontSee('Karawang')
            ->assertDontSee('halo@desahijau.test')
            ->assertDontSee('https://wa.me/628123456789', false)
            ->assertDontSee('https://instagram.com/desahijau', false);

        // Kontak & medsos lengkap tetap tampil di halaman Tentang & Kontak.
        $this->get('/tentang')
            ->assertOk()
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
