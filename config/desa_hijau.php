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

];
