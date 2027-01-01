<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan "Teks utama" (fallback) untuk carousel hero di beranda.
 */
class HeroSetting extends Model
{
    public const DEFAULT_JUDUL = 'Kenali tanaman di sekitar desa kita';

    public const DEFAULT_DESKRIPSI = 'Kenali jenis dan status tanam tanaman di Sukajaya.';

    public const DEFAULT_TOMBOL_TEKS = 'Lihat katalog tanaman';

    public const DEFAULT_TOMBOL_LINK = '/tanaman';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tombol_teks',
        'tombol_link',
    ];

    public static function utama(): self
    {
        $row = static::query()->first();

        if (! $row) {
            $row = static::create([
                'judul' => self::DEFAULT_JUDUL,
                'deskripsi' => self::DEFAULT_DESKRIPSI,
                'tombol_teks' => self::DEFAULT_TOMBOL_TEKS,
                'tombol_link' => self::DEFAULT_TOMBOL_LINK,
            ]);
        }

        return $row;
    }

    public function getJudulTampilAttribute(): string
    {
        return filled($this->judul) ? trim((string) $this->judul) : self::DEFAULT_JUDUL;
    }

    public function getDeskripsiTampilAttribute(): string
    {
        return filled($this->deskripsi) ? trim((string) $this->deskripsi) : self::DEFAULT_DESKRIPSI;
    }

    public function getTombolTeksTampilAttribute(): string
    {
        return filled($this->tombol_teks) ? trim((string) $this->tombol_teks) : self::DEFAULT_TOMBOL_TEKS;
    }

    public function getTombolLinkTampilAttribute(): string
    {
        return filled($this->tombol_link) ? trim((string) $this->tombol_link) : route('plants.index');
    }
}
