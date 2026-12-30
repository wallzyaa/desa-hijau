<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Support\PlantQrCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantShareTest extends TestCase
{
    use RefreshDatabase;

    private function buatJahe(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Jahe',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
            'kategori' => 'Tanaman Obat',
            'deskripsi' => 'Tanaman rimpang aromatik untuk minuman hangat dan bumbu dapur.',
            'status' => 'Sudah ditanam',
            'foto_url' => 'https://contoh.test/jahe.jpg',
        ], $override));
    }

    public function test_blok_bagikan_memuat_whatsapp_salin_web_share_dan_qr_inline(): void
    {
        config(['app.url' => 'https://desa-hijau.example']);
        $plant = $this->buatJahe();
        $url = app(PlantQrCode::class)->url($plant);

        $html = $this->get('/tanaman/'.$plant->slug)
            ->assertOk()
            ->assertSee('Bagikan tanaman')
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee(rawurlencode($url), false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('Salin tautan')
            ->assertSee('Tersalin!')
            ->assertSee('data-copy-fallback', false)
            ->assertSee('value="'.$url.'"', false)
            ->assertSee('data-share-btn', false)
            ->assertSee('navigator.share', false)
            ->assertSee('Unduh QR')
            ->assertSee(route('plants.qr', $plant), false)
            ->assertSee('<svg', false)
            ->assertDontSee('api.qrserver.com', false)
            ->assertDontSee('chart.googleapis.com', false)
            ->getContent();

        $this->assertStringContainsString('aria-label="QR code untuk Jahe"', $html);
    }

    public function test_unduh_qr_publik_mengembalikan_png_dan_svg_valid(): void
    {
        $plant = $this->buatJahe();

        $png = $this->get(route('plants.qr', $plant))
            ->assertOk();

        $this->assertSame('image/png', $png->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="qr-jahe.png"', $png->headers->get('Content-Disposition'));
        $this->assertStringStartsWith("\x89PNG", $png->getContent());

        $svg = $this->get(route('plants.qr', ['plant' => $plant, 'format' => 'svg']))
            ->assertOk();

        $this->assertStringStartsWith('image/svg+xml', $svg->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="qr-jahe.svg"', $svg->headers->get('Content-Disposition'));
        $this->assertStringContainsString('<svg', $svg->getContent());
    }

    public function test_meta_open_graph_halaman_detail_memakai_nama_dan_ringkasan_deskripsi(): void
    {
        $plant = $this->buatJahe([
            'deskripsi' => "Rimpang hangat\nuntuk minuman keluarga & dapur.",
        ]);

        $this->get('/tanaman/'.$plant->slug)
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:url" content="'.url('/tanaman/'.$plant->slug).'"', false)
            ->assertSee('property="og:image" content="https://contoh.test/jahe.jpg"', false)
            ->assertSee('Rimpang hangat untuk minuman keluarga', false);
    }
}
