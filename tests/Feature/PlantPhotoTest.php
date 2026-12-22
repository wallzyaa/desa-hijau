<?php

namespace Tests\Feature;

use App\Support\PlantPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantPhotoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    /**
     * Buat file JPEG berisi tag EXIF Orientation (tanpa library tambahan).
     */
    private function jpegDenganOrientasi(int $width, int $height, int $orientation): string
    {
        $img = imagecreatetruecolor($width, $height);
        imagefill($img, 0, 0, imagecolorallocate($img, 120, 180, 90));

        $tmp = tempnam(sys_get_temp_dir(), 'foto').'.jpg';
        imagejpeg($img, $tmp, 90);
        imagedestroy($img);

        $jpeg = file_get_contents($tmp);
        @unlink($tmp);

        // APP1 EXIF: TIFF little-endian, 1 entri IFD0 = Orientation (0x0112), SHORT.
        $tiff = "II*\x00".pack('V', 8).pack('v', 1)
            .pack('v', 0x0112).pack('v', 3).pack('V', 1).pack('v', $orientation).pack('v', 0)
            .pack('V', 0);

        $payload = "Exif\x00\x00".$tiff;
        $segment = "\xFF\xE1".pack('n', strlen($payload) + 2).$payload;

        $path = tempnam(sys_get_temp_dir(), 'exif').'.jpg';
        file_put_contents($path, substr($jpeg, 0, 2).$segment.substr($jpeg, 2));

        return $path;
    }

    private function store(string $path): array
    {
        $stored = app(PlantPhoto::class)->store(
            new UploadedFile($path, 'foto.jpg', 'image/jpeg', null, true)
        );

        Storage::disk('public')->assertExists($stored);

        return getimagesize(Storage::disk('public')->path($stored));
    }

    public function test_foto_landscape_dengan_exif_orientation_6_diputar_jadi_portrait(): void
    {
        if (! function_exists('exif_read_data')) {
            $this->markTestSkipped('Ekstensi exif tidak tersedia.');
        }

        $path = $this->jpegDenganOrientasi(1200, 900, 6);

        $info = $this->store($path);

        $this->assertSame(900, $info[0]);
        $this->assertSame(1200, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);

        @unlink($path);
    }

    public function test_foto_dengan_exif_orientation_8_diputar_jadi_portrait(): void
    {
        if (! function_exists('exif_read_data')) {
            $this->markTestSkipped('Ekstensi exif tidak tersedia.');
        }

        $path = $this->jpegDenganOrientasi(1200, 900, 8);

        $info = $this->store($path);

        $this->assertSame(900, $info[0]);
        $this->assertSame(1200, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);

        @unlink($path);
    }

    public function test_foto_tanpa_exif_tidak_diputar(): void
    {
        $path = $this->jpegDenganOrientasi(1200, 900, 1);

        $info = $this->store($path);

        $this->assertSame(1200, $info[0]);
        $this->assertSame(900, $info[1]);

        @unlink($path);
    }
}
