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
            // Pita atas: dua kolom 50/50, teks & foto sama-sama di dalam x-container.
            ->assertSee('lg:grid lg:grid-cols-2 lg:items-center lg:gap-10', false)
            ->assertSee('lg:h-[420px]', false)
            ->assertSee('lg:rounded-2xl', false)
            ->assertSee('lg:order-2', false)
            ->assertSee('lg:order-1', false)
            ->assertSee('lg:max-w-[34rem]', false)
            // Blok info: 1 kolom di HP, 2 kolom mulai lg; Ciri-ciri mengisi penuh.
            ->assertSee('grid grid-cols-1 gap-3 lg:grid-cols-2', false)
            ->assertSee('lg:col-span-2', false)
            // Bagian terkait: 2/3/4 kolom selebar kontainer.
            ->assertSee('mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4', false);
    }

    public function test_urutan_blok_detail_tidak_berubah(): void
    {
        $jahe = $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Kunyit', 'kategori' => 'Tanaman Obat', 'famili' => 'Zingiberaceae']);

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSeeInOrder([
                'Klasifikasi ilmiah',
                'Deskripsi',
                'Manfaat',
                'Cara tanam',
                'Perawatan',
                'Ciri-ciri',
                'Bagian yang dimanfaatkan',
                'Estimasi panen',
                'Tanaman sekeluarga',
                'Lihat semua tanaman',
            ])
            ->assertDontSee('Beli bibit');
    }

    public function test_tombol_kembali_ke_halaman_sebelumnya_di_situs(): void
    {
        $jahe = $this->buatJahe();

        $this->get('/tanaman?kategori=Sayuran');

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSee('Kembali')
            ->assertSee('href="'.url('/tanaman?kategori=Sayuran').'"', false);
    }

    public function test_tombol_kembali_kalau_datang_dari_beranda(): void
    {
        $jahe = $this->buatJahe();

        $this->withHeader('referer', url('/'))
            ->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSee('href="'.url('/').'"', false);
    }

    public function test_tombol_kembali_ke_katalog_kalau_dibuka_langsung_tanpa_halaman_sebelumnya(): void
    {
        $jahe = $this->buatJahe();

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSee('href="'.route('plants.index').'"', false);
    }
}
