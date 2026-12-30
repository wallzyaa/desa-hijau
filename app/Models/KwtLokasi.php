<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Kartu lokasi Lahan KWT (Kelompok Wanita Tani) di beranda.
 */
class KwtLokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'foto',
        'lokasi_label',
        'maps_url',
        'urutan',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeUrut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    /**
     * URL foto siap pakai di <img> dengan fallback placeholder.
     */
    public function getFotoSrcAttribute(): string
    {
        $placeholder = asset('images/placeholder-tanaman.svg');
        $foto = trim((string) $this->foto);

        if ($foto === '') {
            return $placeholder;
        }

        if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
            return $foto;
        }

        if (Storage::disk('public')->exists($foto)) {
            return Storage::disk('public')->url($foto);
        }

        return $placeholder;
    }

    /**
     * URL Google Maps aman dari http/https URL atau format koordinat "lat, lng".
     */
    public function getMapsHrefAttribute(): ?string
    {
        $nilai = trim((string) $this->maps_url);

        if ($nilai === '') {
            return null;
        }

        if (static::adalahUrlAman($nilai)) {
            return $nilai;
        }

        if (static::adalahKoordinat($nilai)) {
            [$lat, $lng] = array_map('trim', explode(',', $nilai, 2));

            return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($lat.','.$lng);
        }

        return null;
    }

    public static function adalahUrlAman(string $nilai): bool
    {
        $url = trim($nilai);

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    public static function adalahKoordinat(string $nilai): bool
    {
        $teks = trim($nilai);

        if (! preg_match('/^(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)$/', $teks, $m)) {
            return false;
        }

        $lat = (float) $m[1];
        $lng = (float) $m[2];

        return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;
    }
}
