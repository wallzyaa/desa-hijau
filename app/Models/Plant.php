<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Plant extends Model
{
    use HasFactory;

    public const KATEGORI = ['Sayuran', 'Buah', 'Bunga', 'Tanaman Obat', 'Lainnya'];

    public const STATUS = ['Belum ditanam', 'Sudah ditanam'];

    public const STATUS_BELUM = 'Belum ditanam';

    public const STATUS_SUDAH = 'Sudah ditanam';

    protected $fillable = [
        'nama_tanaman',
        'slug',
        'nama_ilmiah',
        'nama_lokal',
        'nama_lain',
        'sinonim',
        'kategori',
        'famili',
        'kerajaan',
        'divisi',
        'kelas',
        'ordo',
        'deskripsi',
        'ciri_ciri',
        'bagian_dimanfaatkan',
        'manfaat',
        'syarat_tumbuh',
        'cara_tanam',
        'perawatan',
        'estimasi_panen',
        'masa_panen',
        'hama_penyakit',
        'catatan_hama_penyakit',
        'tips_budidaya',
        'catatan',
        'status',
        'foto_url',
        'link_bibit',
    ];

    protected static function booted(): void
    {
        static::saving(function (Plant $plant) {
            // Slug selalu diturunkan dari nama_tanaman (kecuali sudah diisi manual saat import).
            // Nama yang diedit setelah dibuat tidak mengubah slug.
            if (blank($plant->slug)) {
                $plant->slug = static::uniqueSlug($plant->nama_tanaman, $plant->id);
            }

            if (blank($plant->status)) {
                $plant->status = self::STATUS_BELUM;
            }

            // Normalisasi peringkat klasifikasi: trim, huruf pertama kapital, sisanya huruf kecil.
            foreach (['kerajaan', 'divisi', 'kelas', 'ordo'] as $kolom) {
                $nilai = trim((string) $plant->{$kolom});
                $plant->{$kolom} = $nilai === '' ? null : ucfirst(mb_strtolower($nilai));
            }
        });
    }

    /**
     * Buat slug unik dari nama tanaman. Contoh: "Jahe" -> "jahe", jika bentrok -> "jahe-2".
     */
    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'tanaman';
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

    /**
     * Alamat halaman detail memakai slug, bukan id.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Normalisasi famili botani saat disimpan: trim, huruf pertama kapital, sisanya huruf kecil.
     * Contoh: "  solanaceae " -> "Solanaceae". String kosong disimpan sebagai null.
     */
    protected function famili(): Attribute
    {
        return Attribute::make(
            set: function (?string $value): ?string {
                $bersih = trim((string) $value);

                return $bersih === '' ? null : ucfirst(mb_strtolower($bersih));
            },
        );
    }

    /**
     * Tanaman terkait untuk halaman detail.
     *
     * Urutan: (1) famili botani sama -> mode "sekeluarga"; (2) kalau famili kosong atau
     * tidak ada kerabat -> kategori sama -> mode "sekategori"; (3) tidak ada -> hasil kosong.
     * Tanaman itu sendiri tidak ikut. Maksimal 4, "Sudah ditanam" didahulukan lalu terbaru.
     *
     * @return array{mode: 'sekeluarga'|'sekategori'|null, plants: \Illuminate\Database\Eloquent\Collection<int, Plant>}
     */
    public function relatedPlants(): array
    {
        $ambil = fn ($query) => $query
            ->whereKeyNot($this->getKey())
            ->orderByRaw('status = ? desc', [self::STATUS_SUDAH])
            ->orderByDesc('created_at')
            ->orderBy('nama_tanaman')
            ->take(4)
            ->get();

        $famili = trim((string) $this->famili);

        if ($famili !== '') {
            $kunci = str_replace(' ', '', mb_strtolower($famili));

            $sekeluarga = $ambil(
                static::query()->whereRaw("REPLACE(LOWER(TRIM(COALESCE(famili, ''))), ' ', '') = ?", [$kunci])
            );

            if ($sekeluarga->isNotEmpty()) {
                return ['mode' => 'sekeluarga', 'plants' => $sekeluarga];
            }
        }

        $sekategori = $ambil(static::query()->where('kategori', $this->kategori));

        if ($sekategori->isNotEmpty()) {
            return ['mode' => 'sekategori', 'plants' => $sekategori];
        }

        return ['mode' => null, 'plants' => new \Illuminate\Database\Eloquent\Collection()];
    }

    /**
     * Genus botani diturunkan dari kata pertama nama ilmiah (huruf pertama kapital).
     * Contoh: "Zingiber officinale Roscoe" -> "Zingiber".
     */
    public function getGenusAttribute(): ?string
    {
        $kata = Str::of((string) $this->nama_ilmiah)->trim()->explode(' ')->first();

        return blank($kata) ? null : ucfirst(mb_strtolower($kata));
    }

    /**
     * Pecah teks multi-baris menjadi blok tampilan: paragraf atau daftar butir.
     * Baris berawalan "- " menjadi butir; baris lain menjadi paragraf. Baris kosong diabaikan.
     *
     * @return list<array{jenis: 'paragraf'|'butir', isi: string|list<string>}>
     */
    public static function blokTeks(?string $teks): array
    {
        $blok = [];
        $butir = [];

        $tutupButir = function () use (&$blok, &$butir): void {
            if ($butir !== []) {
                $blok[] = ['jenis' => 'butir', 'isi' => $butir];
                $butir = [];
            }
        };

        foreach (preg_split('/\r\n|\r|\n/', (string) $teks) ?: [] as $baris) {
            $baris = trim($baris);

            if ($baris === '') {
                continue;
            }

            if (str_starts_with($baris, '- ')) {
                $butir[] = trim(substr($baris, 2));

                continue;
            }

            $tutupButir();
            $blok[] = ['jenis' => 'paragraf', 'isi' => $baris];
        }

        $tutupButir();

        return $blok;
    }

    /**
     * Daftar langkah (tips budidaya): satu baris satu langkah, nomor/butir di depan dibuang.
     *
     * @return list<string>
     */
    public static function daftarLangkah(?string $teks): array
    {
        $hasil = [];

        foreach (preg_split('/\r\n|\r|\n/', (string) $teks) ?: [] as $baris) {
            $baris = trim($baris);

            if ($baris === '') {
                continue;
            }

            $baris = preg_replace('/^-\s+/', '', $baris);
            $baris = preg_replace('/^\d+[.)]\s+/', '', $baris);
            $baris = trim((string) $baris);

            if ($baris !== '') {
                $hasil[] = $baris;
            }
        }

        return $hasil;
    }

    /**
     * Data hama & penyakit: baris "nama | gejala | pengendalian" menjadi baris tabel;
     * baris yang kolomnya bukan tiga menjadi paragraf.
     *
     * @return array{tabel: list<array{nama: string, gejala: string, pengendalian: string}>, paragraf: list<string>}
     */
    public static function hamaPenyakit(?string $teks): array
    {
        $tabel = [];
        $paragraf = [];

        foreach (preg_split('/\r\n|\r|\n/', (string) $teks) ?: [] as $baris) {
            $baris = trim($baris);

            if ($baris === '') {
                continue;
            }

            $kolom = array_map('trim', explode('|', $baris));

            if (count($kolom) === 3 && $kolom[0] !== '') {
                $tabel[] = ['nama' => $kolom[0], 'gejala' => $kolom[1], 'pengendalian' => $kolom[2]];
            } else {
                $paragraf[] = $baris;
            }
        }

        return ['tabel' => $tabel, 'paragraf' => $paragraf];
    }

    /**
     * Jalur klasifikasi yang terisi: Kerajaan › Divisi › Kelas › Ordo › Famili › Genus › Spesies.
     * Kosong kalau peringkat klasifikasi (kerajaan..famili) belum diisi semua/salah satu pun.
     *
     * @return list<string>
     */
    public function jalurKlasifikasi(): array
    {
        $peringkat = array_values(array_filter([
            $this->kerajaan,
            $this->divisi,
            $this->kelas,
            $this->ordo,
            $this->famili,
        ], fn ($nilai) => filled($nilai)));

        if ($peringkat === []) {
            return [];
        }

        return array_values(array_filter(array_merge($peringkat, [$this->genus, $this->nama_ilmiah]), fn ($nilai) => filled($nilai)));
    }

    /**
     * URL foto yang siap dipakai di <img>.
     * - URL penuh (http/https) dipakai apa adanya.
     * - Path hasil upload admin di disk "public" (mis. plants/jahe.jpg) -> /storage/...
     * - File yang tidak ada / kosong -> gambar placeholder.
     */
    public function getFotoSrcAttribute(): string
    {
        $placeholder = asset('images/placeholder-tanaman.svg');
        $foto = trim((string) $this->foto_url);

        if ($foto === '') {
            return $placeholder;
        }

        if (Str::startsWith($foto, ['http://', 'https://', '//', 'data:'])) {
            return $foto;
        }

        $foto = ltrim($foto, '/');

        if (Str::startsWith($foto, ['images/', 'storage/'])) {
            return asset($foto);
        }

        if (Storage::disk('public')->exists($foto)) {
            return Storage::disk('public')->url($foto);
        }

        return $placeholder;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status === self::STATUS_SUDAH
            ? 'border border-green-700/40 bg-white text-green-800'
            : 'border border-[#9CA3AF] bg-white text-[#374151]';
    }

    public function getStatusDotClassAttribute(): string
    {
        return $this->status === self::STATUS_SUDAH ? 'bg-green-700' : 'bg-gray-400';
    }

    public function getKategoriBadgeClassAttribute(): string
    {
        return match ($this->kategori) {
            'Sayuran' => 'bg-green-100 text-green-800',
            'Buah' => 'bg-orange-100 text-orange-800',
            'Bunga' => 'bg-pink-100 text-pink-800',
            'Tanaman Obat' => 'bg-sky-100 text-sky-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
