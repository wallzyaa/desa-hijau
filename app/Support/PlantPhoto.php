<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlantPhoto
{
    public const MAX_WIDTH = 1200;

    public const JPEG_QUALITY = 80;

    public const DIRECTORY = 'plants';

    /**
     * Simpan foto tanaman ke disk "public":
     * - lebar maksimal 1200 px (tinggi mengikuti rasio, tidak diperbesar),
     * - di-encode ulang jadi JPEG kualitas 80 supaya ringan dibuka di HP,
     * - latar putih untuk gambar transparan (PNG/WebP).
     *
     * Kalau file tidak bisa diproses GD, file asli disimpan apa adanya.
     */
    public function store(UploadedFile $file): ?string
    {
        $jpeg = $this->resizeToJpeg($file->getRealPath());

        if ($jpeg === null) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $path = self::DIRECTORY.'/'.Str::lower(Str::random(32)).'.'.$ext;

            Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));

            return $path;
        }

        $path = self::DIRECTORY.'/'.Str::lower(Str::random(32)).'.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }

    private function resizeToJpeg(string $path): ?string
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

        $newWidth = min($width, self::MAX_WIDTH);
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
}
