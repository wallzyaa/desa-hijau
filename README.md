# Desa Hijau Sukajaya — Katalog Digital Tanaman

Website katalog tanaman untuk program KKN **Desa Hijau Sukajaya**. Pengunjung (terutama dari scan QR di lokasi) bisa melihat daftar tanaman, mencari dan memfilter kategori, lalu membuka detail tanaman: foto, nama ilmiah, deskripsi, ciri-ciri, bagian yang dimanfaatkan, manfaat, cara tanam, perawatan, estimasi panen, status tanam, dan link pembelian bibit.

Admin mengelola data lewat panel Filament (`/admin`).

## Stack

- Laravel 13 + PHP 8.3 + MySQL
- Filament 5 (panel admin)
- Blade + Tailwind CSS 4 (via Vite)
- QR code per tanaman (Fase 4)

## Status fitur

- [x] Fase 1 — migration & model `Plant`, seeder (contoh Jahe + 2 data `[DUMMY]`), perintah `plants:import`, halaman daftar `/tanaman` dan detail `/tanaman/{slug}`, test route
- [x] Fase 2 — admin Filament: login, CRUD tanaman, upload foto, ubah status, dashboard jumlah tanaman per kategori, seeder lokal vs produksi, template CSV
- [x] Fase 3 — pencarian nama (`?q=`), filter kategori (`?kategori=`), muat lebih banyak (`?batas=`), beranda final (hero aman tanpa `hero.jpg`, 4 tanaman unggulan), footer kontak dari config, halaman tentang & kontak `/tentang`
- [ ] Fase 4 — QR code per tanaman + download PNG/SVG + download semua, pengecekan akhir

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

Data 27 tanaman asli belum dimasukkan. Seeder bawaan hanya berisi 1 contoh dari divisi acara (Jahe). Data dummy (`[DUMMY] Bayam Hijau`, `[DUMMY] Mawar Merah`) hanya untuk uji tampilan di lokal.

Template CSV siap isi ada di `docs/template-tanaman.csv` (header + 1 baris contoh Jahe).

### Seeder: lokal vs produksi

- `DatabaseSeeder` (`php artisan migrate --seed`): menjalankan `PlantSeeder` (Jahe) dan **hanya di environment `local`** menambahkan `DummyPlantSeeder`. Di produksi/`testing`, data dummy tidak ikut.
- `ProductionSeeder` (`php artisan db:seed --class=ProductionSeeder --force`): sengaja kosong, tidak menambah tanaman apa pun (termasuk Jahe). Data produksi diisi lewat panel admin `/admin` atau `plants:import`.

### Impor CSV

Setelah CSV 27 tanaman tersedia (isi `docs/template-tanaman.csv` lalu impor, atau pakai file lain):

```bash
php artisan plants:import docs/template-tanaman.csv
```

Kolom CSV yang dibaca (urutan bebas, nama kolom huruf kecil):

`id, nama_tanaman, nama_ilmiah, kategori, deskripsi, ciri_ciri, bagian_dimanfaatkan, manfaat, cara_tanam, perawatan, estimasi_panen, status, foto_url, link_bibit`

- `kategori`: `Sayuran`, `Bunga`, atau `TOGA`.
- `status`: `Belum ditanam` atau `Sudah ditanam` (kosong/tidak dikenal → `Belum ditanam`).
- Slug dibuat otomatis dari `nama_tanaman` dan dipakai di URL `/tanaman/{slug}`.
- Data yang namanya/slug-nya sudah ada akan dilewati, jadi perintah aman dijalankan berulang.
- Baris dengan kategori tidak dikenal dilaporkan sebagai tidak valid dan tidak diimpor.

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
- **Dashboard**: jumlah total tanaman dan jumlah per kategori (Sayuran, Bunga, TOGA).

Pastikan `php artisan storage:link` sudah dijalankan agar foto hasil upload tampil di halaman publik.

## Pengujian

```bash
php artisan test
```

Test mencakup beranda, daftar tanaman, detail tanaman, 404 untuk slug yang tidak ada, pembuatan slug unik, dan perintah impor CSV (termasuk melewati duplikat).

## Tampilan & halaman publik

- `/` — beranda: hero, chip kategori, 4 tanaman unggulan (status "Sudah ditanam" didahulukan, lalu terbaru).
- `/tanaman` — katalog dengan pencarian `?q=`, filter `?kategori=Sayuran|Bunga|TOGA`, dan muat lebih banyak `?batas=12` (kelipatan 12, maks 96). Semua parameter bisa digabung.
- `/tanaman/{slug}` — detail tanaman; blok info yang kosong disembunyikan.
- `/tentang` — halaman tentang program dan kontak.
- Hero beranda memakai `public/images/hero.jpg` kalau file itu ada; kalau belum ada, otomatis pakai gradasi hijau tanpa error 404.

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

**Penting untuk QR:** QR code dibentuk dari `APP_URL`. Jangan mencetak QR sebelum alamat web final dikunci dan dikonfigurasi di `APP_URL`.
