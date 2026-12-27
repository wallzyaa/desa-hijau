<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Support\PlantQrCode;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class QrCodeController extends Controller
{
    public function __construct(private readonly PlantQrCode $qr)
    {
    }

    /**
     * Halaman cetak berisi QR semua tanaman.
     */
    public function print(): View
    {
        $plants = Plant::query()->orderBy('nama_tanaman')->get();

        return view('admin.qr.print', [
            'plants' => $plants,
            'qr' => $this->qr,
        ]);
    }

    /**
     * Halaman QR satu tanaman + tombol unduh PNG/SVG.
     */
    public function show(Plant $plant): View
    {
        return view('admin.qr.show', [
            'plant' => $plant,
            'qr' => $this->qr,
        ]);
    }

    public function png(Plant $plant): Response
    {
        return response($this->qr->png($plant), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-'.$plant->slug.'.png"',
        ]);
    }

    public function svg(Plant $plant): Response
    {
        return response($this->qr->svg($plant), 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="qr-'.$plant->slug.'.svg"',
        ]);
    }

    /**
     * Unduh semua QR sekaligus dalam satu ZIP (PNG + SVG + daftar URL).
     */
    public function zip(): BinaryFileResponse
    {
        $plants = Plant::query()->orderBy('nama_tanaman')->get();

        $path = tempnam(sys_get_temp_dir(), 'qr').'.zip';
        $zip = new ZipArchive();

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat file ZIP.');
        }

        $daftar = [];

        foreach ($plants as $plant) {
            $zip->addFromString('qr-'.$plant->slug.'.png', $this->qr->png($plant));
            $zip->addFromString('qr-'.$plant->slug.'.svg', $this->qr->svg($plant));
            $daftar[] = $plant->slug.' | '.$plant->nama_tanaman.' | '.$this->qr->url($plant);
        }

        $zip->addFromString('daftar-url.txt', implode(PHP_EOL, $daftar).PHP_EOL);
        $zip->close();

        return response()
            ->download($path, 'qr-tanaman-desa-hijau-'.date('Ymd').'.zip', ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }
}
