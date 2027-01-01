<?php

namespace Tests\Feature;

use App\Models\Plant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function buatJahe(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Jahe',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
            'kategori' => 'Tanaman Obat',
            'famili' => 'Zingiberaceae',
            'deskripsi' => 'Tanaman rimpang aromatik.',
            'ciri_ciri' => 'Daun panjang dan batang semu.',
            'bagian_dimanfaatkan' => 'Rimpang',
            'manfaat' => 'Bumbu dan minuman tradisional.',
            'cara_tanam' => 'Potongan rimpang bermata tunas.',
            'perawatan' => 'Media gembur dan lembap.',
            'estimasi_panen' => '8-10 bulan',
            'status' => Plant::STATUS_BELUM,
            'link_bibit' => 'https://contoh.test/bibit-jahe',
        ], $override));
    }

    public function test_detail_memakai_kontainer_bersama_dan_pita_atas_dua_kolom(): void
    {
        $jahe = $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Kunyit', 'kategori' => 'Tanaman Obat', 'famili' => 'Zingiberaceae']);

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSee('max-w-7xl', false)
            ->assertDontSee('max-w-3xl', false)
            // Pita atas: split 50:50 selebar layar, foto penuh di kanan menempel tepi tanpa kartu/rounded/bayangan.
            ->assertSee('lg:grid lg:min-h-[420px] lg:grid-cols-2', false)
            ->assertSee('lg:h-full lg:min-h-[420px]', false)
            ->assertSee('lg:order-2', false)
            ->assertSee('lg:order-1', false)
            ->assertSee('lg:max-w-[34rem]', false)
            // Satu kartu putih bertab dengan garis tepi #C9D5CC (tanpa garis oranye).
            ->assertSee('overflow-hidden rounded-2xl border border-line bg-white shadow-sm', false)
            ->assertSee('data-plant-tabs', false)
            // Bagian terkait: 1 kartu diposisikan di tengah sejajar judul.
            ->assertSee('md:flex md:flex-wrap md:justify-center', false);
    }

    public function test_urutan_blok_detail_tidak_berubah(): void
    {
        $jahe = $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Kunyit', 'kategori' => 'Tanaman Obat', 'famili' => 'Zingiberaceae']);

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSeeInOrder([
                'Klasifikasi ilmiah',
                'Tentang',
                'Budidaya',
                'Manfaat',
                'Bagian yang dimanfaatkan',
                'Perawatan',
                'Tanaman sekeluarga',
                'Kembali ke Beranda',
            ])
            ->assertDontSee('>Deskripsi<', false)
            ->assertDontSee('>Estimasi panen<', false)
            ->assertDontSee('Beli bibit');
    }

    public function test_tombol_kembali_atas_dihapus_dan_tombol_bawah_tetap_ada(): void
    {
        $jahe = $this->buatJahe();

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertDontSee('>Kembali<', false)
            ->assertSee('Kembali ke Beranda')
            ->assertSee('href="'.route('home').'"', false);
    }
}
