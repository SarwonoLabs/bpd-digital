<?php

/**
 * Deskripsi tema — dibaca App\Support\TemaService::daftar().
 *
 * Tema baru dibuat dengan menduplikasi pola folder ini:
 *   resources/themes/{slug}/tema.php   — berkas ini, wajib ada.
 *   resources/themes/{slug}/views/     — opsional, menimpa path yang SAMA
 *                                        PERSIS dengan resources/views/...
 *                                        (mis. views/publik/beranda.blade.php).
 *                                        Berkas yang tidak ditimpa jatuh ke
 *                                        resources/views/... bawaan.
 *   resources/themes/{slug}/screenshot.png — opsional, thumbnail galeri admin.
 *
 * 'pengaturan' adalah skema opsi khas tema ini: tiap opsi berupa array
 *   ['key' => ..., 'label' => ..., 'type' => 'teks'|'textarea'|'warna'|'gambar',
 *    'bawaan' => ..., 'keterangan' => ..., 'grup' => ...]
 * — dirender otomatis sebagai formulir (dikelompokkan per 'grup') oleh
 * TemaController; lihat App\Support\TemaService::rules() untuk tipe yang
 * dikenal.
 *
 * Tema Default sengaja tanpa folder views/ — dialah tampilan publik BPD
 * Digital yang sudah ada, dengan identitas & beranda diatur lewat halaman
 * Pengaturan yang sudah ada sebelumnya. Opsi 'warna_utama'/'warna_muda' di
 * bawah memakai key yang SAMA dengan variabel CSS --tema-warna-utama/-muda
 * di resources/scss/app.scss — nilai bawaannya SENGAJA sama persis dengan
 * fallback SCSS di sana, supaya tema Default tetap identik sampai admin
 * benar-benar mengubahnya lewat halaman Pengaturan Tema ini.
 */
return [
    'nama' => 'Default',
    'deskripsi' => 'Tampilan bawaan BPD Digital — identitas & beranda diatur lewat halaman Pengaturan, warna bisa diubah di sini.',
    'pengaturan' => [
        [
            'key' => 'warna_utama',
            'label' => 'Warna Utama',
            'type' => 'warna',
            'bawaan' => '#0b4a34',
            'keterangan' => 'Dipakai pada navbar, judul, tombol, dan footer halaman publik.',
            'grup' => 'Tampilan',
        ],
        [
            'key' => 'warna_muda',
            'label' => 'Warna Muda',
            'type' => 'warna',
            'bawaan' => '#e7f3ec',
            'keterangan' => 'Dipakai sebagai latar lembut pada kartu layanan & statistik.',
            'grup' => 'Tampilan',
        ],
    ],
];
