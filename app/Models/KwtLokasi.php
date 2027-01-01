<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Kartu dan halaman detail lokasi Lahan KWT (Kelompok Wanita Tani).
 */
class KwtLokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'penjelasan',
        'tahun_berdiri',
        'jumlah_anggota',
        'ketua',
        'jadwal_kegiatan',
        'foto',
        'galeri',
        'lokasi_label',
        'maps_url',
        'narahubung_nama',
        'whatsapp',
        'urutan',
        'aktif',
    ];

    protected static function booted(): void
    {
        static::saving(function (KwtLokasi $kwt): void {
            if (blank($kwt->slug)) {
                $kwt->slug = static::uniqueSlug((string) $kwt->nama, $kwt->id);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'galeri' => 'array',
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Daftar tanaman dari Katalog Tanaman yang dibudidayakan di KWT ini.
     */
    public function plants(): BelongsToMany
    {
        return $this->belongsToMany(Plant::class, 'kwt_lokasi_plant')
            ->orderBy('nama_tanaman');
    }

    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'kwt';
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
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
     * Penjelasan lengkap di halaman detail, fallback ke deskripsi singkat jika kosong.
     */
    public function getPenjelasanTampilAttribute(): ?string
    {
        $penjelasan = trim((string) $this->penjelasan);

        if ($penjelasan !== '') {
            return $penjelasan;
        }

        $deskripsi = trim((string) $this->deskripsi);

        return $deskripsi !== '' ? $deskripsi : null;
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
     * Daftar URL foto galeri kegiatan yang siap dipakai di <img>.
     *
     * @return list<string>
     */
    public function getGaleriSrcAttribute(): array
    {
        return array_column($this->galeri_items, 'url');
    }

    /**
     * Daftar item galeri kegiatan terstruktur (url, judul, keterangan).
     * Mendukung entri string path biasa maupun array asosiatif.
     *
     * @return list<array{url: string, judul: string|null, keterangan: string|null}>
     */
    public function getGaleriItemsAttribute(): array
    {
        $items = is_array($this->galeri) ? $this->galeri : [];
        $hasil = [];

        foreach ($items as $item) {
            if (is_array($item)) {
                $foto = trim((string) ($item['foto'] ?? $item['url'] ?? ''));
                $judul = filled($item['judul'] ?? null) ? trim((string) $item['judul']) : null;
                $keterangan = filled($item['keterangan'] ?? $item['deskripsi'] ?? null)
                    ? trim((string) ($item['keterangan'] ?? $item['deskripsi']))
                    : null;
            } else {
                $foto = trim((string) $item);
                $judul = null;
                $keterangan = null;
            }

            if ($foto === '') {
                continue;
            }

            if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
                $hasil[] = ['url' => $foto, 'judul' => $judul, 'keterangan' => $keterangan];

                continue;
            }

            if (Storage::disk('public')->exists($foto)) {
                $hasil[] = ['url' => Storage::disk('public')->url($foto), 'judul' => $judul, 'keterangan' => $keterangan];
            }
        }

        return $hasil;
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

    /**
     * URL WhatsApp narahubung dari nomor telepon atau tautan wa.me.
     */
    public function getWhatsappHrefAttribute(): ?string
    {
        $nilai = trim((string) $this->whatsapp);

        if ($nilai === '') {
            return null;
        }

        if (static::adalahUrlAman($nilai)) {
            return $nilai;
        }

        $nomor = preg_replace('/\D+/', '', $nilai);

        if ($nomor === '' || strlen($nomor) < 8) {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode('Halo, saya ingin bertanya mengenai '.$this->nama.'.');
    }

    public static function adalahWhatsappValid(string $nilai): bool
    {
        $teks = trim($nilai);

        if ($teks === '') {
            return true;
        }

        if (static::adalahUrlAman($teks)) {
            return true;
        }

        $nomor = preg_replace('/\D+/', '', $teks);

        return strlen($nomor) >= 8 && strlen($nomor) <= 15;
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
