<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Kartu kegiatan "Program Desa Hijau" di beranda: foto, judul, dan deskripsi
 * per kunci kegiatan. Teks yang kosong di database memakai fallback dari
 * config/desa_hijau.php (kunci 'program.kegiatan').
 */
class ProgramFoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'kunci',
        'foto',
        'judul',
        'deskripsi',
        'penjelasan',
        'konten',
        'galeri',
        'penulis',
        'tanggal_kegiatan',
    ];

    protected $casts = [
        'konten' => 'array',
        'galeri' => 'array',
        'tanggal_kegiatan' => 'date',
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
     * Judul kartu yang ditampilkan: judul dari database, atau judul config bila kosong.
     */
    public function getJudulTampilAttribute(): string
    {
        $judul = trim((string) $this->judul);

        if ($judul !== '') {
            return $judul;
        }

        return static::judulUntuk((string) $this->kunci);
    }

    /**
     * Deskripsi kartu yang ditampilkan: deskripsi dari database, atau deskripsi config bila kosong.
     */
    public function getDeskripsiTampilAttribute(): ?string
    {
        $deskripsi = trim((string) $this->deskripsi);

        if ($deskripsi !== '') {
            return $deskripsi;
        }

        $dariConfig = static::kegiatanUntuk((string) $this->kunci)['deskripsi'] ?? null;

        return filled($dariConfig) ? (string) $dariConfig : null;
    }

    /**
     * Tanggal kegiatan terformat huruf kapital bahasa Indonesia, atau null bila kosong.
     */
    public function getTanggalTampilAttribute(): ?string
    {
        if (! $this->tanggal_kegiatan) {
            return null;
        }

        return Str::upper($this->tanggal_kegiatan->locale('id')->translatedFormat('j F Y'));
    }

    /**
     * Blok konten terstruktur (paragraf & gambar) untuk halaman detail program kerja.
     * Jika kolom konten kosong tetapi penjelasan lama terisi, konversi otomatis menjadi
     * blok paragraf agar data lama tetap tampil utuh.
     *
     * @return list<array{type: 'paragraf', teks: string}|array{type: 'gambar', url: string, keterangan: string|null}>
     */
    public function getKontenBlokAttribute(): array
    {
        $items = is_array($this->konten) ? $this->konten : [];
        $blok = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $tipe = (string) ($item['type'] ?? '');
            $data = is_array($item['data'] ?? null) ? $item['data'] : [];

            if ($tipe === 'paragraf') {
                $teks = trim((string) ($data['teks'] ?? ''));
                if ($teks !== '') {
                    $blok[] = ['type' => 'paragraf', 'teks' => $teks];
                }
            } elseif ($tipe === 'gambar') {
                $foto = $data['foto'] ?? null;
                if (is_array($foto)) {
                    $foto = reset($foto);
                }
                $foto = trim((string) $foto);
                if ($foto === '') {
                    continue;
                }

                $url = null;
                if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
                    $url = $foto;
                } elseif (Storage::disk('public')->exists($foto)) {
                    $url = Storage::disk('public')->url($foto);
                }

                if ($url) {
                    $keterangan = filled($data['keterangan'] ?? null) ? trim((string) $data['keterangan']) : null;
                    $blok[] = ['type' => 'gambar', 'url' => $url, 'keterangan' => $keterangan];
                }
            }
        }

        if ($blok !== []) {
            return $blok;
        }

        $penjelasan = trim((string) $this->penjelasan);
        if ($penjelasan === '') {
            return [];
        }

        foreach (preg_split('/\r?\n\s*\r?\n/u', $penjelasan) ?: [] as $paragraf) {
            $teks = trim($paragraf);
            if ($teks !== '') {
                $blok[] = ['type' => 'paragraf', 'teks' => $teks];
            }
        }

        return $blok;
    }

    /**
     * Penjelasan lengkap halaman detail: dari database, atau fallback ke deskripsi singkat.
     */
    public function getPenjelasanTampilAttribute(): ?string
    {
        $penjelasan = trim((string) $this->penjelasan);

        if ($penjelasan !== '') {
            return $penjelasan;
        }

        return $this->deskripsi_tampil;
    }

    /**
     * Daftar URL foto galeri kegiatan yang siap dipakai di <img>.
     *
     * @return list<string>
     */
    public function getGaleriSrcAttribute(): array
    {
        $items = is_array($this->galeri) ? $this->galeri : [];
        $urls = [];

        foreach ($items as $item) {
            $foto = is_array($item)
                ? trim((string) ($item['foto'] ?? $item['url'] ?? ''))
                : trim((string) $item);

            if ($foto === '') {
                continue;
            }

            if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
                $urls[] = $foto;

                continue;
            }

            if (Storage::disk('public')->exists($foto)) {
                $urls[] = Storage::disk('public')->url($foto);
            }
        }

        return $urls;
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
     * Item kegiatan di config untuk satu kunci (array kosong kalau tidak ada).
     *
     * @return array<string, mixed>
     */
    public static function kegiatanUntuk(string $kunci): array
    {
        $kegiatan = collect(config('desa_hijau.program.kegiatan', []))->firstWhere('kunci', $kunci);

        return is_array($kegiatan) ? $kegiatan : [];
    }

    /**
     * Judul kegiatan dari config berdasarkan kunci (fallback ke kunci itu sendiri).
     */
    public static function judulUntuk(string $kunci): string
    {
        $kegiatan = static::kegiatanUntuk($kunci);

        return (string) ($kegiatan['judul'] ?? $kunci);
    }

    /**
     * Deskripsi kegiatan dari config berdasarkan kunci (fallback null).
     */
    public static function deskripsiUntuk(string $kunci): ?string
    {
        $deskripsi = static::kegiatanUntuk($kunci)['deskripsi'] ?? null;

        return filled($deskripsi) ? (string) $deskripsi : null;
    }
}
