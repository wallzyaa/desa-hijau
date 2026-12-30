# Desa Hijau Sukajaya — Katalog Digital Tanaman

Website katalog tanaman untuk program KKN **Desa Hijau Sukajaya**. Pengunjung (terutama dari scan QR di lokasi) bisa melihat daftar tanaman, mencari dan memfilter kategori, lalu membuka detail tanaman: foto, nama ilmiah, deskripsi, ciri-ciri, bagian yang dimanfaatkan, manfaat, cara tanam, perawatan, estimasi panen, status tanam, dan link pembelian bibit.

Admin mengelola data lewat panel Filament (`/admin`).

## Stack

- Laravel 13 + PHP 8.3 + MySQL
- Filament 5 (panel admin)
- Blade + Tailwind CSS 4 (via Vite)
- QR code per tanaman (Fase 4)

## Status fitur

- [x] Fase 1 — migration & model `Plant`, seeder (data lokal 11 tanaman), perintah `plants:import`, halaman daftar `/tanaman` dan detail `/tanaman/{slug}`, test route
- [x] Fase 2 — admin Filament: login, CRUD tanaman, upload foto, ubah status, dashboard jumlah tanaman per kategori, seeder lokal vs produksi, template CSV
- [x] Fase 3 — pencarian nama (`?q=`), filter kategori (`?kategori=`), muat lebih banyak (`?batas=`), beranda final (carousel slide hero dari admin, 4 tanaman unggulan), navbar pil mengambang, badge kategori pastel & status bergaris, footer dengan rentang tahun & kredit dari env, kontak dari config, halaman tentang & kontak `/tentang`, kategori Sayuran/Buah/Bunga/Tanaman Obat/Lainnya, importer CSV, data lokal dari data final tim (11 tanaman)
- [x] Fase 4 — QR code per tanaman (isi = `APP_URL` + `/tanaman/{slug}`), unduh PNG/SVG per tanaman, halaman cetak semua QR, unduh semua QR (ZIP berisi PNG + SVG + daftar URL), akses khusus admin

## Setup lokal

Prasyarat: PHP 8.3+, Composer, Node.js 20+, MySQL (di sini memakai Laragon).

```bash
git clone https://github.com/wallzyaa/desa-hijau.git
cd desa-hijau

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Sesuaikan bagian database di `.env`:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desa_hijau
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `desa_hijau` di Laragon (menu Database / HeidiSQL), lalu:

```bash
php artisan migrate --seed
npm run build      # atau `npm run dev` saat mengembangkan tampilan
php artisan serve  # buka http://localhost:8000
```

Catatan: di Git Bash pada Windows, perintah `composer` bawaan Laragon bisa gagal karena masalah path. Jalankan lewat PowerShell/CMD, atau panggil langsung `php "D:/laragon/bin/composer/composer.phar" <perintah>`.

## Data tanaman

Kategori yang dipakai: **Sayuran, Buah, Bunga, Tanaman Obat, Lainnya** (konstanta `Plant::KATEGORI`).

Data tanaman di lokal diambil dari **data final tim** `database/seeders/data/tanaman-desa-hijau.csv` (11 tanaman, UTF-8 dengan BOM): 6 Sayuran (Terong Ungu, Tomat, Cabai Merah Keriting, Cabai Rawit, Kubis, Seledri), 4 Tanaman Obat (Kencur, Jahe Emprit, Salam, Kumis Kucing), 1 Bunga (Bugenvil). Kategori **Buah** dan **Lainnya** belum ada datanya di CSV ini. `DummyPlantSeeder` mengimpor CSV itu lewat service `PlantImporter`, membersihkan sisa data dummy lama (CSV contoh divisi acara) bila ada, lalu **khusus data uji lokal** menandai Terong Ungu, Tomat, Cabai Rawit, dan Jahe Emprit sebagai "Sudah ditanam" agar beranda bisa diuji. Seeder idempoten.

Template CSV siap isi ada di `docs/template-tanaman.csv` (semua kolom + 1 baris contoh Jahe).

### Seeder: lokal vs produksi

- `DatabaseSeeder` (`php artisan migrate --seed`): **hanya di environment `local`** menjalankan `DummyPlantSeeder`. Di production/`testing` tidak menambah tanaman apa pun.
- `ProductionSeeder`: kosong.
- **Jangan jalankan `php artisan db:seed` di server produksi.** Data asli diisi lewat panel admin `/admin` atau `php artisan plants:import`. Seeder hanya untuk pengembangan lokal.

### Impor CSV (`plants:import`)

```bash
php artisan plants:import path/ke/data.csv            # tambah baru, lewati yang sudah ada
php artisan plants:import path/ke/data.csv --update   # perbarui data yang sudah ada (dicocokkan lewat slug/nama)
```

- Mendukung UTF-8 dengan BOM, pemisah koma, dan teks multi-baris di dalam tanda kutip (baris baru dipertahankan; baris kosong di ujung dibuang).
- Nama kolom mengikuti format divisi acara dan diterjemahkan otomatis:

  | Kolom CSV | Kolom tabel `plants` |
  |---|---|
  | `manfaat_kegunaan` | `manfaat` |
  | `estimasi_panen_atau_berbunga` | `estimasi_panen` |
  | `status_penanaman` | `status` |
  | `link_pencarian_bibit` | `link_bibit` |
  | `url_foto` | `foto_url` |
  | `family`, `famili_botani` | `famili` |

  Kolom lain yang tidak dikenal (mis. `bentuk_bibit_disarankan`, `kata_kunci_foto`) diabaikan tanpa error dan tidak pernah disimpan/ditampilkan.
- Kolom profil lengkap yang dikenali (nama kolom persis seperti di CSV): `nama_lokal`, `nama_lain`, `sinonim`, `kerajaan`, `divisi`, `kelas`, `ordo`, `syarat_tumbuh`, `masa_panen`, `hama_penyakit`, `catatan_hama_penyakit`, `tips_budidaya`, `catatan`. Lihat `docs/template-tanaman.csv` untuk daftar lengkap + contoh.
- `kategori`: `Sayuran`, `Buah`, `Bunga`, `Tanaman Obat` (ejaan `TOGA`/`toga`/`tanaman obat` diterima), `Lainnya`. Kategori tidak dikenal dilaporkan sebagai baris tidak valid dan tidak diimpor.
- `status`: `Belum ditanam` atau `Sudah ditanam` (kosong/tidak dikenal → `Belum ditanam`).
- `url_foto` kosong → memakai gambar placeholder.
- Slug dibuat otomatis dari `nama_tanaman` dan dipakai di URL `/tanaman/{slug}`. Mengubah `nama_tanaman` setelah data dibuat tidak mengubah slug.
- Tanpa `--update`: data yang namanya/slug-nya sudah ada dilewati (aman dijalankan berulang). Dengan `--update`: kolom dari CSV (yang ada di header) menimpa data lama, slug tetap, dan `foto_url` yang sudah terisi tidak ditimpa nilai kosong. Laporan akhir: `X ditambahkan, Y diperbarui, Z dilewati, N tidak valid`.

**Format teks multi-baris di CSV**

| Kolom | Aturan |
|---|---|
| `deskripsi`, `manfaat`, `syarat_tumbuh`, `masa_panen`, `perawatan`, `catatan_hama_penyakit`, `catatan` | Baris berawalan `- ` menjadi butir daftar (`<ul>`); baris lain menjadi paragraf. |
| `hama_penyakit` | Satu baris satu hama, tiga kolom dipisah ` \| `: `nama \| gejala \| pengendalian`. Baris yang kolomnya bukan tiga ditampilkan sebagai paragraf. |
| `tips_budidaya` | Satu langkah per baris, tanpa nomor; ditampilkan sebagai daftar bernomor (`<ol>`). |

## Akun admin

Panel admin ada di `/admin` (Filament). Hanya user dengan `is_admin = true` yang bisa masuk panel; user baru tanpa `is_admin` akan ditolak (403). Tidak ada halaman registrasi publik.

Buat akun admin lewat terminal — password tidak disimpan di seeder maupun repo:

```bash
php artisan make:filament-user
```

Perintah ini otomatis menandai user baru sebagai `is_admin = true`. Isi nama, email, dan password.

Di produksi:
- Jalankan `php artisan make:filament-user` di server (atau lewat SSH/terminal hosting) untuk membuat admin baru.
- Kalau akun sudah ada di tabel `users` tapi belum bisa masuk, set `is_admin = 1`:
  ```bash
  php artisan tinker --execute="App\Models\User::where('email', 'email@admin')->update(['is_admin' => true]);"
  ```
- Jangan pernah mengisi password admin di seeder atau commit ke repo.

Di panel admin tersedia:
- **Tanaman**: daftar, cari, tambah, edit, hapus, ubah status tanam, dan unggah foto (disimpan di `storage/app/public/plants`, tampil di halaman publik lewat `/storage/...`). Foto maksimal 8 MB dan otomatis diperkecil saat upload: lebar maksimal 1200 px, JPEG kualitas 80.
- **Dashboard**: jumlah total tanaman dan jumlah per kategori (Sayuran, Buah, Bunga, Tanaman Obat, Lainnya).

Pastikan `php artisan storage:link` sudah dijalankan agar foto hasil upload tampil di halaman publik.

## QR code tanaman (admin)

Di `/admin/plants`:
- Tombol **QR** di setiap baris membuka halaman QR tanaman itu: pratinjau QR, alamat URL, tombol **Unduh PNG** dan **Unduh SVG**.
- Tombol **Halaman cetak QR** membuka satu halaman berisi QR semua tanaman (siap dicetak, ada tombol "Cetak halaman ini").
- Tombol **Unduh semua QR (ZIP)** mengunduh satu file ZIP berisi `qr-{slug}.png`, `qr-{slug}.svg`, dan `daftar-url.txt` untuk semua tanaman.

Alamat di dalam QR dibentuk dari `APP_URL` di `.env` (`APP_URL` + `/tanaman/{slug}`). Halaman QR hanya bisa dibuka admin (`is_admin = true`); tamu diarahkan ke `/admin/login`, non-admin 403. Halaman publik tidak menampilkan QR.

> **Penting sebelum mencetak QR:** kunci alamat/domain final dulu dan pastikan `APP_URL` di server sudah memakai alamat itu. QR yang sudah tercetak dan ditempel **tidak bisa diubah** — kalau domain berubah, semua QR harus dicetak ulang.

## Pengujian

```bash
php artisan test
```

Test mencakup beranda, daftar tanaman, detail tanaman, 404 untuk slug yang tidak ada, pembuatan slug unik, dan perintah impor CSV (termasuk melewati duplikat).

## Tampilan & halaman publik

- `/` — beranda: carousel slide hero (dari admin), chip kategori, 4 tanaman unggulan (status "Sudah ditanam" didahulukan, lalu terbaru).
- `/tanaman` — katalog dengan pencarian `?q=`, filter `?kategori=Sayuran|Buah|Bunga|Tanaman Obat|Lainnya`, dan muat lebih banyak `?batas=12` (kelipatan 12, maks 96). Semua parameter bisa digabung. Chip filter selalu menampilkan semua kategori.
- `/tanaman/{slug}` — detail tanaman; blok info yang kosong disembunyikan. Untuk kategori Tanaman Obat ada catatan kecil bahwa informasi bersifat umum.
- `/tentang` — halaman tentang program dan kontak.
- Navbar berbentuk pil putih mengambang (fixed) di semua halaman publik; di beranda navbar mengambang di atas hero. Isi kanan (semua lebar): Beranda, ikon cari (≥640 px), tombol Katalog, ikon **Masuk admin** (SVG log-in inline, tautan ke `/admin`, `aria-label`/`title="Masuk admin"`). Di HP (360–390 px) ukuran dipadatkan: pil `px-3`, jarak antarbutton `gap-0.5`, teks 13 px, tombol Katalog `px-3`, ikon masuk 40 px, logo 32 px.
- Badge kategori: pil pastel satu warna per kategori. Badge status: pil bergaris putih dengan titik warna (hijau tua = Sudah ditanam, abu-abu = Belum ditanam).

## Slide hero (carousel beranda)

Kelola di `/admin/hero-slides` (menu **Slide Hero**):
- Unggah gambar (maks 8 MB, otomatis diperkecil ke lebar maks 1600 px, JPEG kualitas 80, rotasi EXIF), isi teks alternatif, atur urutan dengan drag, saklar aktif, hapus.
- Maksimal **5 slide aktif**; slide nonaktif tetap tersimpan tapi tidak tampil di beranda dan tidak dihitung dalam batas 5.
- Beranda menampilkan slide aktif berurutan sebagai carousel geser (CSS scroll-snap) dengan titik indikator dan autoplay 5 detik (berhenti saat disentuh/digeser atau kursor di atasnya). Kalau hanya 1 slide: tanpa titik dan tanpa autoplay. Kalau tidak ada slide aktif: hero memakai gradasi hijau.
- `public/images/hero.jpg` tidak dipakai lagi.

## Polesan tampilan

- **Kontainer bersama**: lebar konten publik diatur di satu tempat — `resources/views/components/container.blade.php` (`x-container`: `mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8`) — dipakai navbar, teks hero, konten beranda/katalog, halaman detail, footer. Halaman tentang memakai lebar baca `max-w-3xl` di tengah. Grid kartu: 2 kolom (HP), 3 (`sm`), 4 (`lg`). Footer 2 kolom di desktop.
- **Hero desktop (≥1024 px)**: tinggi 72vh (min 560 px), judul `text-6xl`, kalimat penjelas `text-lg`, blok teks sejajar kiri navbar (maks ±38rem), lapisan gelap berupa gradien dari kiri. Tampilan HP tidak berubah. Carousel beranda: autoplay tiap 5 detik tetap jalan walau kursor di atas carousel; berhenti hanya saat ditekan/digeser (pointer/touch) atau klik titik indikator, lalu jalan lagi 3 detik setelah dilepas.
- **Kartu tanaman**: saat kursor di atas kartu (hanya perangkat hover), kartu mendapat bayangan gelap `hover:shadow-[0_12px_28px_rgba(0,0,0,0.25)]` (setara `shadow-xl` hitam 25%) dengan `transition-shadow duration-200`; garis tepi tetap abu-abu muda dan latar tetap putih (tanpa efek hijau). Berlaku di katalog, "Tanaman unggulan", dan bagian terkait. Fokus keyboard ditandai `focus-visible:outline-green-700`.
- **Detail tanaman**: pita atas `x-plant-hero` — di ≥1024 px pita `bg-green-100` dengan garis bawah `border-b border-green-300` berisi dua kolom **50/50** di dalam `x-container` (jarak 40 px): teks di kiri (sejajar tepi navbar), foto sebagai kartu terpisah di kanan (`lg:h-[420px]`, sudut membulat, `bg-white`, `ring-1 ring-green-300`, `shadow-lg shadow-green-900/10`). Pita mulai dari atas halaman (navbar mengambang di atasnya; halaman detail tidak memakai `pt-20` layout). Isi teks: "← Kembali" (`x-back-link`), breadcrumb `{Famili} › {Genus}` (italic, kalau famili terisi), badge kategori & status, judul `lg:text-5xl`, nama ilmiah, ringkasan deskripsi ≤180 karakter (potong di akhir kalimat/batas kata), klasifikasi ringkas (`x-classification`: Famili/Genus/Spesies tanpa kartu — dipindah dari bawah blok info), tombol "Beli bibit". Di <lg: foto 4:3 selebar layar di atas, lalu teks satu kolom. Di bawah pita: `x-container` berisi blok info 2 kolom (`lg`, Ciri-ciri `lg:col-span-2`), kartu fakta, catatan Tanaman Obat, `x-related-plants`, tombol "Lihat semua tanaman". Blok info memakai komponen `x-info-block` (kartu hijau muda + ikon per bagian) dan `x-info-fact` untuk Bagian yang dimanfaatkan & Estimasi panen (berdampingan, turun satu kolom di bawah 380 px). Lalu bagian terkait lewat `x-related-plants` (`Plant::relatedPlants()`): **"Tanaman sekeluarga"** (famili botani sama, maks 4, judul saja tanpa baris keterangan tambahan), atau fallback **"Tanaman lain"** (kategori sama) kalau famili kosong/tidak ada kerabat; disembunyikan kalau tidak ada tanaman lain sama sekali. Kolom `famili` dinormalisasi saat disimpan (trim, huruf pertama kapital).
- **Judul halaman**: `{Halaman} | {APP_NAME}` (nama aplikasi dari config). Favicon daun `public/favicon.svg`.
- **Open Graph / Twitter card**: `og:title`, `og:description`, `og:type`, `og:url`, `og:image` + `twitter:card`. `og:image` di detail = foto tanaman (URL absolut); kalau tidak ada → `public/images/og-default.png` bila tersedia → slide hero aktif pertama; kalau tidak ada keduanya tag `og:image` tidak dirender. (`public/images/og-default.png` belum disediakan; tambahkan bila mau gambar default khusus.)
- **Halaman 404** memakai layout publik dengan tombol ke katalog dan beranda.
- **Admin**: aksi massal "Tandai sudah ditanam" dan "Tandai belum ditanam" (dengan konfirmasi & notifikasi jumlah).

## Footer

```env
DESA_HIJAU_TAHUN_MULAI=2026
DESA_HIJAU_KREDIT=
```

Footer menampilkan `© {tahunMulai}-{tahunSekarang} Desa Hijau Sukajaya. {kredit}`. Kalau tahun mulai sama dengan tahun sekarang hanya satu angka yang tampil; kalau `DESA_HIJAU_KREDIT` kosong hanya bagian hak cipta yang tampil.

## Kontak & media sosial

Diisi lewat `.env` (opsional). Bagian yang kosong tidak ditampilkan di footer maupun halaman `/tentang`:

```env
DESA_HIJAU_ALAMAT=
DESA_HIJAU_EMAIL=
DESA_HIJAU_TELEPON=
DESA_HIJAU_INSTAGRAM=
DESA_HIJAU_FACEBOOK=
DESA_HIJAU_YOUTUBE=
```

Nilai dibaca lewat `config/desa_hijau.php`. Isi `INSTAGRAM`/`FACEBOOK`/`YOUTUBE` cukup nama pengguna tanpa `@`.

## Program Kerja Desa Hijau (beranda)

Teks bagian **"Program Kerja Desa Hijau"** di beranda diatur di `config/desa_hijau.php` pada kunci `program`:

- `program.judul` — judul bagian.
- `program.pengantar` — kalimat pengantar di bawah judul.
- `program.kegiatan` — daftar kegiatan; tiap item berisi `kunci` (dipakai untuk mencocokkan foto), `ikon` (`tunas`, `tetesan`, `daur_ulang`), `judul`, dan `deskripsi`.

**Foto, judul, dan deskripsi tiap program kerja diatur admin** lewat menu **Foto Program Kerja** di panel (`/admin/program-fotos`): pilih program kerja → ubah judul/deskripsi (kosongkan untuk memakai teks bawaan) dan unggah/ganti foto (disimpan di `storage/app/public/program`, diperkecil maks 1200 px, JPEG kualitas 80). Baris untuk setiap `kunci` di config dibuat otomatis saat halaman admin dibuka. Kartu menampilkan foto di atas (rasio 4:3) lalu judul + deskripsi; kalau foto kosong/dihapus, kartu kembali memakai ikon. Judul/deskripsi yang tersimpan di tabel `program_fotos` dipakai lebih dulu; kalau kosong, tampilan memakai `program.kegiatan` dari config. Aksen warna panel admin memakai hijau situs (`#166534`). Kosongkan `program.kegiatan` (`[]`) untuk menyembunyikan seluruh bagian dari beranda. Tampilan kartu ada di `resources/views/components/program-card.blade.php`.

## Catatan foto

- Selama foto asli belum tersedia, tampilan memakai gambar placeholder `public/images/placeholder-tanaman.svg`.
- Foto yang diunggah lewat admin disimpan di disk `public` (jalankan `php artisan storage:link` di server).
- Kolom `foto_url` bisa berisi URL penuh (mis. `https://...`) atau path file di disk `public`.
- Saat upload, foto otomatis diperkecil (lebar maks 1200 px, JPEG kualitas 80) dan diputar sesuai orientasi EXIF supaya foto portrait dari HP tidak miring. Rotasi EXIF hanya jalan kalau ekstensi PHP `exif` aktif; kalau tidak ada, foto tetap tersimpan tanpa error (hanya orientasinya tidak dikoreksi).
- Ekstensi PHP yang dibutuhkan hosting: `gd` (dengan dukungan **JPEG** dan **WebP**), `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `zip`; `exif` disarankan. Cek dengan `php -r "print_r(gd_info());"`.

## Deploy (ringkas)

1. Upload/kloning repo ke hosting, arahkan document root ke folder `public/`.
2. Salin `.env`, isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-final`, dan kredensial database.
3. Jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --class=ProductionSeeder --force   # kosong; data diisi lewat admin atau plants:import
   php artisan storage:link
   php artisan optimize
   ```
4. Build aset: `npm ci && npm run build`.
5. Pastikan folder `storage/` dan `bootstrap/cache/` bisa ditulis.
6. Ekstensi PHP untuk QR: `gd` (untuk PNG) dan `zip` (untuk unduh semua QR dalam ZIP).

**Penting untuk QR:** QR code dibentuk dari `APP_URL`. Jangan mencetak QR sebelum alamat web final dikunci dan dikonfigurasi di `APP_URL`.
