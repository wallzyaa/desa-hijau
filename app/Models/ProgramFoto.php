<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Foto untuk kartu kegiatan "Program Desa Hijau" di beranda.
 * Teks kegiatan tetap di config/desa_hijau.php (kunci 'program'); tabel ini
 * hanya menyimpan foto per kunci kegiatan.
 */
class ProgramFoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'kunci',
        'foto',
    ];

    /**
     * URL foto siap pakai di <img>, atau null kalau belum ada foto / file hilang.
     */
    public function getFotoSrcAttribute(): ?string
    {
        $foto = trim((string) $this->foto);

        if ($foto === '') {
            return null;
        }

        if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
            return $foto;
        }

        if (Storage::disk('public')->exists($foto)) {
            return Storage::disk('public')->url($foto);
        }

        return null;
    }

    /**
     * Peta kunci => ProgramFoto untuk semua kegiatan yang ada di config.
     *
     * @return \Illuminate\Support\Collection<string, ProgramFoto>
     */
    public static function untukProgram(): \Illuminate\Support\Collection
    {
        $kunci = collect(config('desa_hijau.program.kegiatan', []))
            ->pluck('kunci')
            ->filter()
            ->values()
            ->all();

        if ($kunci === []) {
            return collect();
        }

        return static::query()->whereIn('kunci', $kunci)->get()->keyBy('kunci');
    }

    /**
     * Buat baris kosong untuk setiap kegiatan di config kalau belum ada.
     * Dipakai halaman admin supaya semua kegiatan langsung bisa diunggah fotonya.
     */
    public static function pastikanBaris(): void
    {
        foreach (config('desa_hijau.program.kegiatan', []) as $kegiatan) {
            $kunci = trim((string) ($kegiatan['kunci'] ?? ''));

            if ($kunci !== '') {
                static::firstOrCreate(['kunci' => $kunci]);
            }
        }
    }

    /**
     * Judul kegiatan dari config berdasarkan kunci (fallback ke kunci itu sendiri).
     */
    public static function judulUntuk(string $kunci): string
    {
        $kegiatan = collect(config('desa_hijau.program.kegiatan', []))->firstWhere('kunci', $kunci);

        return (string) ($kegiatan['judul'] ?? $kunci);
    }
}
