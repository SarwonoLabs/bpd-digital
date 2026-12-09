<?php

$daftar = fn (mixed $nilai): array => array_values(array_filter(array_map('trim', explode(',', (string) $nilai))));

return [
    /*
    |--------------------------------------------------------------------------
    | Host & Proxy Tepercaya
    |--------------------------------------------------------------------------
    | trusted_hosts: host yang diizinkan selain host APP_URL (dan subdomainnya); header Host palsu ditolak.
    | trusted_proxies: IP proxy/CDN tepercaya (koma), atau * bila di belakang proxy yang dikuasai sendiri.
    */
    'trusted_hosts' => $daftar(env('TRUSTED_HOSTS')),
    'trusted_proxies' => ($proksi = env('TRUSTED_PROXIES')) === '*' ? '*' : $daftar($proksi),

    /*
    |--------------------------------------------------------------------------
    | Header Keamanan HTTP
    |--------------------------------------------------------------------------
    | Diterapkan oleh App\Http\Middleware\HeaderKeamanan pada setiap respons web.
    */

    'csp_aktif' => (bool) env('CSP_AKTIF', true),
    'csp_hanya_laporan' => (bool) env('CSP_HANYA_LAPORAN', false),

    /*
    | Direktif Content-Security-Policy.
    |
    | Memakai nonce untuk skrip sebaris, sehingga script-src TIDAK memerlukan
    | 'unsafe-inline'. Penanda {nonce} diganti nilai acak per permintaan oleh
    | middleware. Domain Google ditambahkan khusus untuk widget reCAPTCHA v2.
    */
    'csp' => [
        'default-src' => ["'self'"],
        'base-uri' => ["'self'"],
        'object-src' => ["'none'"],
        'frame-ancestors' => ["'self'"],
        'form-action' => ["'self'"],
        'script-src' => [
            "'self'",
            '{nonce}',
            "'strict-dynamic'",
            'https://www.google.com',
            'https://www.gstatic.com',
        ],
        'style-src' => ["'self'", "'unsafe-inline'"],
        // Gambar produk pada iklan Desanta (lihat IklanController) dihosting
        // di server lisensi, bukan di pemasangan ini — tanpa ini, CSP diam-diam
        // memblokirnya dan <img> tampil kosong/rusak.
        'img-src' => ["'self'", 'data:', 'blob:', rtrim((string) env('LISENSI_SERVER', 'https://desanta.id'), '/')],
        'font-src' => ["'self'", 'data:'],
        'connect-src' => ["'self'"],
        'frame-src' => [
            'https://www.google.com',
            'https://recaptcha.google.com',
        ],
        'media-src' => ["'self'"],
        'worker-src' => ["'self'", 'blob:'],
        'manifest-src' => ["'self'"],
    ],

    /*
    |--------------------------------------------------------------------------
    | Kebijakan Kata Sandi
    |--------------------------------------------------------------------------
    */

    'sandi' => [
        'bawaan_admin' => env('SANDI_BAWAAN_ADMIN', 'BpdDigital#2026'),

        'panjang_minimal' => (int) env('SANDI_MINIMAL', 8),

        'wajib_huruf_angka' => (bool) env('SANDI_WAJIB_HURUF_ANGKA', true),

        'daftar_lemah' => [
            'password', 'password1', 'passw0rd', 'admin', 'admin123', 'administrator',
            'katasandi', 'kata sandi', 'rahasia', 'rahasia123', 'qwerty', 'qwerty123',
            'abc123', '12345', '123456', '1234567', '12345678', '123456789', '1234567890',
            '111111', '000000', '11111111', 'iloveyou', 'letmein', 'welcome',
            'bpd123', 'bpddigital', 'desa123', 'ketua123', 'sekretaris123', 'user123',
            'default', 'changeme', 'sandi123',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pembatasan Percobaan Masuk
    |--------------------------------------------------------------------------
    | Selain pembatasan per menit, akun dikunci sementara setelah sejumlah
    | kegagalan beruntun untuk meredam serangan tebak kata sandi.
    */

    'login' => [
        'batas_per_menit' => (int) env('LOGIN_BATAS_PER_MENIT', 5),
        'batas_kunci_akun' => (int) env('LOGIN_BATAS_KUNCI', 10),
        'durasi_kunci_menit' => (int) env('LOGIN_DURASI_KUNCI', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Laju Endpoint Publik
    |--------------------------------------------------------------------------
    | Nilai dihitung per menit, berdasarkan alamat IP. Mencegah spam/abuse
    | pada formulir yang tidak memerlukan login.
    */

    'batas_laju' => [
        'aspirasi_ajukan' => (int) env('BATAS_ASPIRASI_AJUKAN', 5),
        'aspirasi_cek_status' => (int) env('BATAS_ASPIRASI_CEK_STATUS', 20),
        'usulan_pembangunan_ajukan' => (int) env('BATAS_USULAN_AJUKAN', 5),
        'survei_isi' => (int) env('BATAS_SURVEI_ISI', 10),
        'musdes_daftar' => (int) env('BATAS_MUSDES_DAFTAR', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Unggahan Berkas
    |--------------------------------------------------------------------------
    */

    'unggahan' => [
        'ukuran_maks_kb' => (int) env('UNGGAHAN_MAKS_KB', 2048),
        'lebar_maks_px' => (int) env('UNGGAHAN_LEBAR_MAKS', 4000),
        'tinggi_maks_px' => (int) env('UNGGAHAN_TINGGI_MAKS', 4000),
    ],
];
