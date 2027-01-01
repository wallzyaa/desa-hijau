<?php

namespace Tests\Feature;

use App\Models\Plant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantHeroTest extends TestCase
{
    use RefreshDatabase;

    private function buat(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Tomat',
            'nama_ilmiah' => 'Solanum lycopersicum L.',
            'kategori' => 'Sayuran',
            'famili' => 'Solanaceae',
            'deskripsi' => 'Tanaman sayuran buah dengan buah bulat berwarna merah.',
            'link_bibit' => 'https://contoh.test/bibit-tomat',
        ], $override));
    }

    public function test_pita_atas_memakai_komponen_dan_foto_eager_priority_tinggi(): void
    {
        $tomat = $this->buat(['foto_url' => 'https://contoh.test/tomat.jpg']);

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('aria-label="Ringkasan tanaman"', false)
            ->assertSee('border-b border-[#0B1C14] bg-[#112A1E]', false)
            ->assertSee('text-white', false)
            ->assertSee('loading="eager"', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('lg:grid lg:min-h-[420px] lg:grid-cols-2', false)
            ->assertSee('lg:h-full lg:min-h-[420px]', false)
            ->assertDontSee('ring-1 ring-white/15 shadow-lg shadow-black/25', false);
    }

    public function test_breadcrumb_famili_genus_dihapus_dan_klasifikasi_hanya_tampil_kalau_famili_terisi(): void
    {
        $tomat = $this->buat();

        $respons = $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('Klasifikasi ilmiah')
            ->assertSeeInOrder(['Famili', 'Solanaceae', 'Genus', 'Solanum', 'Spesies', 'Solanum lycopersicum L.']);

        $html = $respons->getContent();
        $matches = [];
        $this->assertSame(1, preg_match('/<section[^>]*aria-label="Ringkasan tanaman"[^>]*>(.*?)<\/section>/s', $html, $matches));
        $this->assertStringNotContainsString('Solanaceae › Solanum', $matches[1]);

        // Klasifikasi hanya muncul sekali (tidak ada blok lama di bawah blok info).
        $this->assertSame(1, substr_count($html, 'aria-label="Klasifikasi ilmiah"'));

        $tanpaFamili = $this->buat(['nama_tanaman' => 'Kangkung', 'famili' => null, 'nama_ilmiah' => 'Ipomoea aquatica Forssk.']);

        $this->get('/tanaman/'.$tanpaFamili->slug)
            ->assertOk()
            ->assertDontSee('›')
            ->assertDontSee('Klasifikasi ilmiah')
            ->assertDontSee('Genus');
    }

    public function test_klasifikasi_tampil_di_pita_atas_tanpa_tombol_beli_bibit(): void
    {
        $tomat = $this->buat();

        $respons = $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('Klasifikasi ilmiah')
            ->assertDontSee('Beli bibit');

        $matches = [];
        $this->assertSame(1, preg_match('/<section[^>]*aria-label="Ringkasan tanaman"[^>]*>(.*?)<\/section>/s', $respons->getContent(), $matches));
        $this->assertStringNotContainsString('Solanaceae › Solanum', $matches[1]);
    }

    public function test_ringkasan_deskripsi_dipotong_di_batas_kata_dengan_elipsis(): void
    {
        $panjang = trim(str_repeat('tanaman sayuran tumbuh subur di pekarangan warga desa ', 6));
        $tomat = $this->buat(['deskripsi' => $panjang]);

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('…')
            // Deskripsi lengkap tetap ada di blok Deskripsi.
            ->assertSee($panjang);
    }

    public function test_ringkasan_deskripsi_dipotong_di_akhir_kalimat(): void
    {
        $kalimat = 'Tanaman sayuran buah yang ditanam warga di pekarangan rumah.';
        $sisa = str_repeat('Kalimat lanjutan yang cukup panjang untuk membuat deskripsi melebihi batas seratus delapan puluh karakter. ', 2);
        $tomat = $this->buat(['deskripsi' => $kalimat.' '.$sisa]);

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee($kalimat)
            ->assertDontSee('…');
    }

    public function test_ringkasan_deskripsi_tidak_tampil_kalau_deskripsi_kosong(): void
    {
        $tanpaDeskripsi = $this->buat(['deskripsi' => null, 'manfaat' => 'Bahan sambal.']);

        $this->get('/tanaman/'.$tanpaDeskripsi->slug)
            ->assertOk()
            ->assertDontSee('>Deskripsi<', false)
            ->assertSee('Manfaat')
            ->assertSee('Bahan sambal.');
    }

    public function test_tanpa_foto_memakai_placeholder_di_kolom_foto(): void
    {
        $tomat = $this->buat(['foto_url' => null]);

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('placeholder-tanaman.svg', false)
            ->assertSee('object-contain', false)
            ->assertDontSee('object-cover', false);

        $svg = file_get_contents(public_path('images/placeholder-tanaman.svg'));
        $this->assertStringContainsString('Foto belum tersedia', $svg);
        $this->assertStringNotContainsString('Foto tanaman belum tersedia', $svg);
    }

    public function test_dengan_foto_memakai_object_cover_tanpa_placeholder(): void
    {
        $tomat = $this->buat(['foto_url' => 'https://contoh.test/tomat.jpg']);

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertSee('object-cover', false)
            ->assertSee('https://contoh.test/tomat.jpg', false)
            ->assertDontSee('Foto tanaman belum tersedia');
    }

    public function test_tombol_beli_bibit_tidak_tampil_meski_link_bibit_terisi(): void
    {
        $denganLink = $this->buat(['link_bibit' => 'https://contoh.test/bibit-tomat']);

        $this->get('/tanaman/'.$denganLink->slug)
            ->assertOk()
            ->assertDontSee('Beli bibit')
            ->assertDontSee('https://contoh.test/bibit-tomat', false);
    }

    public function test_halaman_detail_tanpa_padding_atas_layout_karena_pita_mulai_di_atas(): void
    {
        $tomat = $this->buat();

        $this->get('/tanaman/'.$tomat->slug)
            ->assertOk()
            ->assertDontSee('flex-1 pt-20', false);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee('flex-1 pt-20', false);
    }
}
