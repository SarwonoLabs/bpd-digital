<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kunci publik penerbit lisensi — HANYA UNTUK PENGEMBANGAN
    |--------------------------------------------------------------------------
    |
    | Nilai yang sebenarnya dipakai TIDAK diambil dari sini. Ia tertanam di
    | dalam kode, pada tetapan BAWAAN di app/Support/KunciPenerbit.php — lihat
    | keterangan di sana untuk alasannya (sama persis dengan presensi-sekolah
    | dan aplikasi lain yang memakai lisensi Desanta; penandatangannya satu
    | pasangan kunci untuk semua aplikasi).
    |
    */

    'kunci_publik' => env('LISENSI_KUNCI_PUBLIK'),

    /*
    |--------------------------------------------------------------------------
    | Alamat server lisensi
    |--------------------------------------------------------------------------
    */

    'server' => rtrim(env('LISENSI_SERVER', 'https://desanta.id'), '/'),

    'batas_waktu' => (int) env('LISENSI_BATAS_WAKTU', 15),

    /*
    |--------------------------------------------------------------------------
    | Kode aplikasi ini pada katalog Desanta
    |--------------------------------------------------------------------------
    |
    | Dikirim saat menebus lisensi dan saat lapor-diri (iklan + statistik
    | pemasangan), dan diperiksa pada isi lisensi yang diterima.
    |
    */

    'kode_aplikasi' => 'bpd-digital',

];
