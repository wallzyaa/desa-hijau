<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlantPhoto
{
    public const MAX_WIDTH = 1920;

    public const JPEG_QUALITY = 85;

    public const DIRECTORY = 'plants';

    /**
     * Aturan validasi lebar minimal khusus untuk file gambar yang baru diunggah.
     * Path string lama yang sudah tersimpan akan dilewati agar gambar lama tetap aman.
     */
    public static function minWidthRule(int $minWidth, string $message): \Closure
    {
        return static function (string $attribute, $value, \Closure $fail) use ($minWidth, $message): void {
            $files = is_array($value) ? $value : [$value];

            foreach ($files as $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $path = $file->getRealPath();
                if (! $path || ! is_file($path)) {
                    continue;
                }

                $info = @getimagesize($path);
                if ($info === false) {
                    continue;
                }

                if ((int) $info[0] < $minWidth) {
                    $fail($message);

                    return;
                }
            }
        };
    }

    /**
     * Simpan foto tanaman ke disk "public":
     * - lebar maksimal 1920 px (tinggi mengikuti rasio, tidak diperbesar),
     * - di-encode ulang jadi JPEG kualitas 85 agar tajam dan tetap ringan,
     * - latar putih untuk gambar transparan (PNG/WebP).
     *
     * Kalau file tidak bisa diproses GD, file asli disimpan apa adanya.
     */
    public function store(UploadedFile $file, int $maxWidth = self::MAX_WIDTH, string $directory = self::DIRECTORY): ?string
    {
        $jpeg = $this->resizeToJpeg($file->getRealPath(), $maxWidth);

        if ($jpeg === null) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $path = $directory.'/'.Str::lower(Str::random(32)).'.'.$ext;

            Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));

            return $path;
        }

        $path = $directory.'/'.Str::lower(Str::random(32)).'.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }

    private function resizeToJpeg(string $path, int $maxWidth = self::MAX_WIDTH): ?string
    {
        if (@getimagesize($path) === false) {
            return null;
        }

        $contents = @file_get_contents($path);
        $source = $contents === false ? false : @imagecreatefromstring($contents);

        if ($source === false) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        $source = $this->applyExifOrientation($source, $path);
        $width = imagesx($source);
        $height = imagesy($source);

        $newWidth = min($width, $maxWidth);
        $newHeight = max(1, (int) round($height * $newWidth / $width));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        $ok = imagejpeg($canvas, null, self::JPEG_QUALITY);
        $output = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        return $ok && is_string($output) && $output !== '' ? $output : null;
    }

    /**
     * Putar gambar sesuai tag EXIF Orientation supaya foto portrait dari HP
     * tidak tampil miring. Kalau ekstensi exif tidak ada, gambar dibiarkan
     * apa adanya tanpa error.
     */
    private function applyExifOrientation(\GdImage $image, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $background = imagecolorallocate($image, 255, 255, 255);

        switch ($orientation) {
            case 2:
                imageflip($image, IMG_FLIP_HORIZONTAL);

                return $image;
            case 3:
                $rotated = imagerotate($image, 180, $background);
                break;
            case 4:
                imageflip($image, IMG_FLIP_VERTICAL);

                return $image;
            case 5:
                $rotated = imagerotate($image, -90, $background);
                if ($rotated !== false) {
                    imageflip($rotated, IMG_FLIP_HORIZONTAL);
                }
                break;
            case 6:
                // Foto diambil dengan HP diputar: perlu diputar 90 derajat searah jarum jam.
                $rotated = imagerotate($image, -90, $background);
                break;
            case 7:
                $rotated = imagerotate($image, 90, $background);
                if ($rotated !== false) {
                    imageflip($rotated, IMG_FLIP_HORIZONTAL);
                }
                break;
            case 8:
                // Perlu diputar 90 derajat berlawanan arah jarum jam.
                $rotated = imagerotate($image, 90, $background);
                break;
            default:
                return $image;
        }

        if ($rotated === false) {
            return $image;
        }

        imagedestroy($image);

        return $rotated;
    }
}
