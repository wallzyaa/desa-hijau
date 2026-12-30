<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak & Media Sosial Desa Hijau Sukajaya
    |--------------------------------------------------------------------------
    |
    | Diisi lewat .env. Bagian yang kosong tidak ditampilkan di footer maupun
    | halaman tentang.
    |
    */

    'alamat' => env('DESA_HIJAU_ALAMAT'),

    'email' => env('DESA_HIJAU_EMAIL'),

    'telepon' => env('DESA_HIJAU_TELEPON'),

    'instagram' => env('DESA_HIJAU_INSTAGRAM'),

    'facebook' => env('DESA_HIJAU_FACEBOOK'),

    'youtube' => env('DESA_HIJAU_YOUTUBE'),

    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | tahun_mulai dipakai untuk rentang hak cipta (mis. 2026-2027). kredit
    | opsional, contoh: "Dibuat oleh KKN UNSIKA 2026/2027, Kelompok 2".
    |
    */

    'tahun_mulai' => (int) env('DESA_HIJAU_TAHUN_MULAI', 2026),

    'kredit' => env('DESA_HIJAU_KREDIT'),

    /*
    |--------------------------------------------------------------------------
    | Program Desa Hijau (beranda)
    |--------------------------------------------------------------------------
    |
    | Bagian "Program Desa Hijau" di beranda: judul, pengantar, dan daftar
    | kegiatan. Kosongkan 'kegiatan' ([]) untuk menyembunyikan seluruh bagian.
    | Ikon yang tersedia: tunas, tetesan, daur_ulang.
    | 'kunci' dipakai untuk mencocokkan foto yang diunggah admin (tabel
    | program_fotos); kalau foto belum ada, kartu memakai ikon.
    |
    */

    'program' => [
        'judul' => 'Program Kerja Desa Hijau',
        'pengantar' => 'Penghijauan dan pengelolaan lingkungan melalui penanaman tanaman, pemanfaatan sampah organik, dan pengolahan sampah anorganik.',
        'kegiatan' => [
            [
                'kunci' => 'penanaman',
                'ikon' => 'tunas',
                'judul' => 'Penanaman tanaman',
                'deskripsi' => 'Menanam sayuran, bunga, dan tanaman obat keluarga (TOGA) di lingkungan desa. Informasi tiap tanaman bisa dibaca di katalog ini.',
            ],
            [
                'kunci' => 'biopori',
                'ikon' => 'tetesan',
                'judul' => 'Biopori',
                'deskripsi' => 'Lubang resapan di tanah yang diisi sampah organik, membantu air meresap dan sampah menjadi kompos.',
            ],
            [
                'kunci' => 'pemilahan',
                'ikon' => 'daur_ulang',
                'judul' => 'Pemilahan sampah',
                'deskripsi' => 'Tempat pemilahan sampah organik dan anorganik agar sampah bisa dimanfaatkan kembali.',
            ],
        ],
    ],

];
