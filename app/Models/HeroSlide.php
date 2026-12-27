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
}
