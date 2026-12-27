<?php

namespace App\Support;

use App\Models\Plant;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/**
 * Pembuat QR code tanaman. Isi QR adalah alamat halaman detail tanaman
 * yang dibentuk dari APP_URL, supaya mudah diganti saat domain final dikunci.
 */
class PlantQrCode
{
    public function url(Plant $plant): string
    {
        return rtrim((string) config('app.url'), '/').'/tanaman/'.$plant->slug;
    }

    /**
     * SVG lengkap dengan header XML (untuk file unduhan).
     */
    public function svg(Plant $plant, int $scale = 8): string
    {
        return $this->renderer(QROutputInterface::MARKUP_SVG, $scale)->render($this->url($plant));
    }

    /**
     * SVG tanpa header XML (untuk disisipkan langsung ke halaman HTML).
     */
    public function svgInline(Plant $plant, int $scale = 6): string
    {
        return trim(preg_replace('/^<\?xml[^>]*\?>\s*/', '', $this->svg($plant, $scale)));
    }

    /**
     * Isi file PNG (bukan data URI).
     */
    public function png(Plant $plant, int $scale = 12): string
    {
        return $this->renderer(QROutputInterface::GDIMAGE_PNG, $scale)->render($this->url($plant));
    }

    private function renderer(string $outputType, int $scale): QRCode
    {
        $options = new QROptions([
            'outputType' => $outputType,
            'eccLevel' => EccLevel::M,
            'scale' => $scale,
            'addQuietzone' => true,
            'imageBase64' => false,
        ]);

        return new QRCode($options);
    }
}
