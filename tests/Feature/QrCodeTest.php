<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\User;
use App\Support\PlantQrCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class QrCodeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function buatJahe(): Plant
    {
        return Plant::create([
            'nama_tanaman' => 'Jahe',
            'kategori' => 'Tanaman Obat',
            'status' => 'Belum ditanam',
        ]);
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->buatJahe();

        $this->get('/admin/qr')->assertRedirect('/admin/login');
        $this->get('/admin/qr/jahe')->assertRedirect('/admin/login');
        $this->get('/admin/qr/jahe/png')->assertRedirect('/admin/login');
        $this->get('/admin/qr/zip')->assertRedirect('/admin/login');
    }

    public function test_user_tanpa_is_admin_ditolak(): void
    {
        $this->buatJahe();
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/qr')->assertForbidden();
        $this->actingAs($user)->get('/admin/qr/jahe/png')->assertForbidden();
        $this->actingAs($user)->get('/admin/qr/zip')->assertForbidden();
    }

    public function test_url_qr_memakai_app_url(): void
    {
        $plant = $this->buatJahe();

        config(['app.url' => 'https://desa-hijau.example']);

        $this->assertSame('https://desa-hijau.example/tanaman/jahe', app(PlantQrCode::class)->url($plant));
    }

    public function test_halaman_qr_satu_tanaman_menampilkan_qr_dan_tombol_unduh(): void
    {
        $plant = $this->buatJahe();

        $this->actingAs($this->admin())
            ->get('/admin/qr/jahe')
            ->assertOk()
            ->assertSee('Jahe')
            ->assertSee('/tanaman/jahe', false)
            ->assertSee('Unduh PNG')
            ->assertSee('Unduh SVG')
            ->assertSee('/admin/qr/jahe/png', false)
            ->assertSee('/admin/qr/jahe/svg', false)
            ->assertSee('<svg', false);
    }

    public function test_unduh_png_menghasilkan_file_png(): void
    {
        $this->buatJahe();

        $response = $this->actingAs($this->admin())->get('/admin/qr/jahe/png');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString('attachment; filename="qr-jahe.png"', $response->headers->get('Content-Disposition'));

        // Tanda tangan file PNG: 89 50 4E 47
        $this->assertSame("\x89PNG", substr($response->getContent(), 0, 4));
    }

    public function test_unduh_svg_menghasilkan_file_svg(): void
    {
        $this->buatJahe();

        $response = $this->actingAs($this->admin())->get('/admin/qr/jahe/svg');

        $response->assertOk();
        $this->assertStringContainsString('image/svg+xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="qr-jahe.svg"', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    public function test_unduh_semua_qr_berupa_zip_berisi_png_dan_svg(): void
    {
        $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Bayam Hijau', 'kategori' => 'Sayuran']);

        $response = $this->actingAs($this->admin())->get('/admin/qr/zip');

        $response->assertOk();
        $this->assertStringContainsString('application/zip', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('qr-tanaman-desa-hijau-', $response->headers->get('Content-Disposition'));

        $path = tempnam(sys_get_temp_dir(), 'zipuji').'.zip';
        file_put_contents($path, $response->streamedContent());

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($path) === true);

        $nama = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $nama[] = $zip->getNameIndex($i);
        }

        $zip->close();
        @unlink($path);

        sort($nama);

        $this->assertSame([
            'daftar-url.txt',
            'qr-bayam-hijau.png',
            'qr-bayam-hijau.svg',
            'qr-jahe.png',
            'qr-jahe.svg',
        ], $nama);
    }

    public function test_halaman_cetak_qr_berisi_semua_tanaman(): void
    {
        $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Bayam Hijau', 'kategori' => 'Sayuran']);

        $this->actingAs($this->admin())
            ->get('/admin/qr')
            ->assertOk()
            ->assertSee('QR Code Tanaman')
            ->assertSee('Jahe')
            ->assertSee('Bayam Hijau')
            ->assertSee('Total 2 tanaman')
            ->assertSee('Cetak halaman ini')
            ->assertSee('Unduh semua QR (ZIP)')
            ->assertSee('/tanaman/jahe', false)
            ->assertSee('/tanaman/bayam-hijau', false);
    }

    public function test_daftar_tanaman_di_admin_punya_aksi_qr(): void
    {
        $this->buatJahe();

        $this->actingAs($this->admin())
            ->get('/admin/plants')
            ->assertOk()
            ->assertSee('Halaman cetak QR')
            ->assertSee('Unduh semua QR (ZIP)')
            ->assertSee('/admin/qr/jahe', false);
    }
}
