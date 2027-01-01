<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSlide extends Model
{
    use HasFactory;

    /**
     * Batas maksimal slide yang boleh aktif bersamaan.
     */
    public const MAX_AKTIF = 5;

    protected $fillable = [
        'gambar',
        'teks_alternatif',
        'judul',
        'deskripsi',
        'tombol_teks',
        'tombol_link',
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
     * Jumlah slide aktif (opsional mengecualikan satu record, untuk edit).
     */
    public static function jumlahAktif(?int $kecualiId = null): int
    {
        return static::query()
            ->where('aktif', true)
            ->when($kecualiId, fn ($q) => $q->whereKeyNot($kecualiId))
            ->count();
    }

    public static function bolehAktif(?int $kecualiId = null): bool
    {
        return static::jumlahAktif($kecualiId) < self::MAX_AKTIF;
    }

    /**
     * URL gambar siap pakai di <img> dengan fallback placeholder.
     */
    public function getGambarSrcAttribute(): string
    {
        $placeholder = asset('images/placeholder-tanaman.svg');
        $gambar = trim((string) $this->gambar);

        if ($gambar === '') {
            return $placeholder;
        }

        if (Str::startsWith($gambar, ['http://', 'https://', '//', 'data:'])) {
            return $gambar;
        }

        if (Storage::disk('public')->exists($gambar)) {
            return Storage::disk('public')->url($gambar);
        }

        return $placeholder;
    }

    /**
     * Kembalikan teks yang tampil untuk slide ini, memakai "Teks utama" bila kolom kosong.
     *
     * @return array{judul: string, deskripsi: string, tombol_teks: string, tombol_link: string}
     */
    public function tampilUntuk(?HeroSetting $utama = null): array
    {
        $utama ??= HeroSetting::utama();

        $link = trim((string) $this->tombol_link);

        return [
            'judul' => filled($this->judul) ? trim((string) $this->judul) : $utama->judul_tampil,
            'deskripsi' => filled($this->deskripsi) ? trim((string) $this->deskripsi) : $utama->deskripsi_tampil,
            'tombol_teks' => filled($this->tombol_teks) ? trim((string) $this->tombol_teks) : $utama->tombol_teks_tampil,
            'tombol_link' => $link !== '' && HeroSetting::adalahLinkAman($link) ? $link : $utama->tombol_link_tampil,
        ];
    }
}
