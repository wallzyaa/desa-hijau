<?php

namespace Tests\Feature;

use App\Filament\Resources\Plants\Pages\ListPlants;
use App\Models\HeroSlide;
use App\Models\Plant;
use App\Models\User;
use Database\Seeders\DummyPlantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PagePolishTest extends TestCase
{
    use RefreshDatabase;

    private function buatJahe(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Jahe',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
            'kategori' => 'Tanaman Obat',
            'deskripsi' => 'Tanaman rimpang aromatik yang digunakan sebagai bumbu dan bahan minuman tradisional.',
            'ciri_ciri' => 'Daun panjang, batang semu, dan rimpang beraroma khas.',
            'bagian_dimanfaatkan' => 'Rimpang',
            'manfaat' => 'Digunakan sebagai bumbu dan minuman tradisional.',
            'cara_tanam' => 'Menggunakan potongan rimpang yang memiliki mata tunas.',
            'perawatan' => 'Media gembur, lembap, dan tidak tergenang.',
            'estimasi_panen' => '8-10 bulan',
            'status' => 'Belum ditanam',
            'foto_url' => null,
            'link_bibit' => 'https://shopee.co.id/search?keyword=bibit%20jahe',
        ], $override));
    }

    public function test_judul_halaman_memakai_nama_aplikasi_dari_config(): void
    {
        $this->buatJahe();

        $this->get('/')->assertOk()->assertSee('<title>Beranda | Desa Hijau Sukajaya</title>', false);
        $this->get('/tanaman')->assertOk()->assertSee('<title>Katalog Tanaman | Desa Hijau Sukajaya</title>', false);
        $this->get('/tanaman/jahe')->assertOk()->assertSee('<title>Jahe | Desa Hijau Sukajaya</title>', false);
        $this->get('/tentang')->assertOk()->assertSee('<title>Tentang | Desa Hijau Sukajaya</title>', false);
        $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('<title>Halaman tidak ditemukan | Desa Hijau Sukajaya</title>', false);

        config(['app.name' => 'Nama Uji']);

        $this->get('/')->assertOk()->assertSee('<title>Beranda | Nama Uji</title>', false);
    }

    public function test_layout_publik_punya_favicon_daun(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('favicon.svg', false)
            ->assertSee('rel="icon"', false);
    }

    public function test_meta_open_graph_dan_twitter_card_ada_di_beranda_dan_detail(): void
    {
        $this->buatJahe(['foto_url' => 'https://contoh.test/jahe.jpg']);

        // Beranda
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:type"', false)
            ->assertSee('property="og:url"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('name="twitter:title"', false);

        // Detail: pakai foto tanaman dan deskripsi singkat.
        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('property="og:image" content="https://contoh.test/jahe.jpg"', false)
            ->assertSee('name="twitter:image" content="https://contoh.test/jahe.jpg"', false)
            ->assertSee('summary_large_image', false)
            ->assertSee('Tanaman rimpang aromatik', false);
    }

    public function test_detail_tanpa_foto_tidak_merender_og_image_kalau_tidak_ada_fallback(): void
    {
        $this->buatJahe(['foto_url' => null]);

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertDontSee('property="og:image"', false)
            ->assertDontSee('name="twitter:image"', false)
            ->assertSee('name="twitter:card" content="summary"', false);
    }

    public function test_detail_tanpa_foto_memakai_slide_hero_pertama_sebagai_og_image(): void
    {
        $this->buatJahe(['foto_url' => null]);
        HeroSlide::create(['gambar' => 'https://contoh.test/slide-og.jpg', 'urutan' => 1, 'aktif' => true]);

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('property="og:image" content="https://contoh.test/slide-og.jpg"', false);
    }

    public function test_halaman_404_ramah_memakai_layout_publik(): void
    {
        $this->get('/halaman-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Lihat katalog tanaman')
            ->assertSee('Ke beranda')
            ->assertSee('Desa Hijau Sukajaya');
    }

    public function test_aksi_massal_tandai_sudah_dan_belum_ditanam(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $a = Plant::create(['nama_tanaman' => 'Cabai Rawit', 'kategori' => 'Sayuran', 'status' => 'Belum ditanam']);
        $b = Plant::create(['nama_tanaman' => 'Bayam Hijau', 'kategori' => 'Sayuran', 'status' => 'Belum ditanam']);
        $c = Plant::create(['nama_tanaman' => 'Jahe', 'kategori' => 'Tanaman Obat', 'status' => 'Sudah ditanam']);

        $this->actingAs($admin);

        Livewire::test(ListPlants::class)
            ->callTableBulkAction('tandai_sudah_ditanam', [$a, $b])
            ->assertHasNoActionErrors()
            ->assertNotified('2 tanaman ditandai sudah ditanam');

        $this->assertSame('Sudah ditanam', $a->fresh()->status);
        $this->assertSame('Sudah ditanam', $b->fresh()->status);

        Livewire::test(ListPlants::class)
            ->callTableBulkAction('tandai_belum_ditanam', [$a, $c])
            ->assertHasNoActionErrors()
            ->assertNotified('2 tanaman ditandai belum ditanam');

        $this->assertSame('Belum ditanam', $a->fresh()->status);
        $this->assertSame('Belum ditanam', $c->fresh()->status);
    }

    public function test_blok_info_detail_memakai_komponen_kartu_hijau_dan_fakta(): void
    {
        $this->buatJahe();

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee('rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white', false)
            ->assertSee('Bagian yang dimanfaatkan')
            ->assertSee('Estimasi panen')
            ->assertSee('8-10 bulan');
    }

    public function test_hero_desktop_punya_kelas_tinggi_dan_judul_besar(): void
    {
        HeroSlide::create(['gambar' => 'https://contoh.test/slide.jpg', 'urutan' => 1, 'aktif' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('lg:text-6xl', false)
            ->assertSee('lg:min-h-[560px]', false)
            ->assertSee('lg:from-green-950/90', false)
            ->assertSee('lg:max-w-[38rem]', false);
    }

    public function test_tanaman_sekeluarga_untuk_jahe_emprit_menampilkan_kencur_tanpa_baris_tambahan(): void
    {
        $this->seed(DummyPlantSeeder::class);

        // Samakan created_at agar urutan hanya ditentukan nama (tidak tergantung waktu impor).
        \Illuminate\Support\Facades\DB::table('plants')->update(['created_at' => now()->subMinute()]);

        $this->get('/tanaman/jahe-emprit')
            ->assertOk()
            ->assertSee('Tanaman sekeluarga')
            ->assertSee('Kencur')
            ->assertDontSee('Salam')
            ->assertDontSee('kerabat')
            ->assertDontSee('Famili = kelompok tanaman yang berkerabat dekat');
    }

    public function test_tanaman_terkait_mendahulukan_yang_sudah_ditanam(): void
    {
        $utama = Plant::create(['nama_tanaman' => 'Utama', 'kategori' => 'Lainnya']);
        $belum = Plant::create(['nama_tanaman' => 'A Belum', 'kategori' => 'Lainnya', 'status' => 'Belum ditanam']);
        $sudah = Plant::create(['nama_tanaman' => 'Z Sudah', 'kategori' => 'Lainnya', 'status' => 'Sudah ditanam']);

        $this->get('/tanaman/'.$utama->slug)
            ->assertOk()
            ->assertSeeInOrder(['Z Sudah', 'A Belum']);
    }

    public function test_tanaman_terkait_disembunyikan_kalau_tidak_ada_tanaman_lain(): void
    {
        $this->buatJahe();

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertDontSee('Tanaman lain');
    }

    public function test_kontainer_bersama_max_w_7xl_dipakai_navbar_konten_dan_footer(): void
    {
        $this->buatJahe();

        foreach (['/', '/tanaman', '/tentang'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('max-w-7xl', false)
                ->assertSee('sm:px-6 lg:px-8', false)
                ->assertDontSee('max-w-5xl', false);
        }

        // Detail memakai kontainer bersama; tentang memakai lebar baca max-w-3xl.
        $this->get('/tanaman/jahe')->assertOk()->assertSee('max-w-7xl', false);
        $this->get('/tentang')->assertOk()->assertSee('mx-auto max-w-3xl', false);
    }

    public function test_grid_kartu_2_kolom_hp_3_kolom_sm_4_kolom_lg(): void
    {
        $this->seed(DummyPlantSeeder::class);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4', false);
    }

    public function test_footer_empat_kolom_sukatani_purwakarta_di_desktop(): void
    {
        $this->get('/')->assertOk()->assertSee('bg-[#112A1E]', false)
            ->assertSee('grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4', false)
            ->assertSee('Kec. Sukatani, Kab. Purwakarta')
            ->assertDontSee('Karawang')
            ->assertSee('https://sukajaya.id', false)
            ->assertSee('Website resmi dan informasi pelayanan Desa Sukajaya.')
            ->assertSee('border-t border-white/15 pt-6 text-center', false);
    }

    public function test_tombol_search_navbar_disembunyikan_hanya_di_halaman_katalog(): void
    {
        $this->buatJahe();

        $this->get('/')->assertOk()->assertSee('aria-label="Cari tanaman"', false);
        $this->get('/tanaman/jahe')->assertOk()->assertSee('aria-label="Cari tanaman"', false);
        $this->get('/tentang')->assertOk()->assertSee('aria-label="Cari tanaman"', false);
        $this->get('/tanaman')->assertOk()->assertDontSee('aria-label="Cari tanaman"', false);
    }
}
