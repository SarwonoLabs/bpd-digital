@extends('layouts.publik')

@section('title', 'Beranda')

@section('content')
{{-- Bentuk daun dipakai ulang oleh dekorasi hero, ilustrasi, dan latar CTA. --}}
<svg width="0" height="0" class="position-absolute" aria-hidden="true">
    <defs>
        <g id="daun">
            <path d="M0 0 C24 -20 28 -66 0 -104 C-28 -66 -24 -20 0 0 Z" />
            <path d="M0 -4 L0 -96 M0 -22 L15 -38 M0 -42 L18 -60 M0 -62 L14 -78 M0 -22 L-15 -38 M0 -42 L-18 -60 M0 -62 L-14 -78"
                  fill="none" stroke="rgba(255,255,255,.55)" stroke-width="1.6" stroke-linecap="round" />
        </g>
        <g id="daun-lebar">
            <path d="M0 0 C52 -30 62 -112 0 -172 C-62 -112 -52 -30 0 0 Z" />
            <path d="M0 -6 C2 -60 2 -110 0 -164 M1 -40 C14 -50 26 -62 34 -78 M1 -72 C14 -82 24 -94 30 -110 M1 -104 C10 -112 18 -124 22 -138 M-1 -40 C-14 -50 -26 -62 -34 -78 M-1 -72 C-14 -82 -24 -94 -30 -110 M-1 -104 C-10 -112 -18 -124 -22 -138"
                  fill="none" stroke="rgba(255,255,255,.7)" stroke-width="2.2" stroke-linecap="round" />
        </g>
    </defs>
</svg>

<section class="hero-public">
    <div class="hero-bg" style="background-image: url('{{ asset('assets/images/hero.jpg') }}')"></div>

    {{-- Daun lebar yang sangat samar, terpotong di tepi kiri (tanpa batang). --}}
    <svg class="hero-leaves" viewBox="0 0 300 640" preserveAspectRatio="xMinYMin meet" aria-hidden="true">
        <use href="#daun-lebar" transform="translate(70 200) rotate(52) scale(1)" />
        <use href="#daun-lebar" transform="translate(30 290) rotate(18) scale(1.25)" />
        <use href="#daun-lebar" transform="translate(95 380) rotate(40) scale(1.15)" />
        <use href="#daun-lebar" transform="translate(20 470) rotate(-8) scale(1.35)" />
        <use href="#daun-lebar" transform="translate(110 560) rotate(30) scale(1.05)" />
        <use href="#daun-lebar" transform="translate(30 630) rotate(8) scale(1.2)" />
    </svg>

    <div class="container hero-content">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7 col-xl-6">
                <h1 class="hero-title" style="white-space: pre-line">{{ setting('beranda.judul', \App\Models\Pengaturan::judulBerandaBawaan()) }}</h1>
                <p class="hero-subtitle">{{ setting('identitas.tagline') }}</p>
                <p class="hero-desc" style="white-space: pre-line">{{ setting('beranda.deskripsi', \App\Models\Pengaturan::BERANDA_DESKRIPSI_BAWAAN) }}</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('publik.aspirasi.ajukan') }}" class="btn btn-primary btn-hero">
                        <i class="bi bi-send-fill me-2"></i>Ajukan Aspirasi<i class="bi bi-arrow-right ms-3"></i>
                    </a>
                    <a href="{{ route('publik.aspirasi.cek-status') }}" class="btn btn-hero btn-hero-outline">
                        <i class="bi bi-search me-2"></i>Cek Status Aspirasi
                    </a>
                </div>
            </div>
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end align-self-start">
                <figure class="quote-card mb-0">
                    <i class="bi bi-quote quote-icon"></i>
                    <blockquote class="mb-3">{{ setting('beranda.kutipan', \App\Models\Pengaturan::BERANDA_KUTIPAN_BAWAAN) }}</blockquote>
                    <figcaption>BPD Desa {{ setting('identitas.nama_desa') }}</figcaption>
                </figure>
            </div>
        </div>
    </div>

    {{-- Gelombang: pita hijau tua dari kiri yang meruncing & memudar ke
         tengah, sapuan hijau di kanan dengan garis terang di atasnya, foto
         desa tetap terlihat di antara keduanya. --}}
    <svg class="hero-wave" viewBox="0 0 1440 200" preserveAspectRatio="none" aria-hidden="true">
        {{-- Warna gradien dekorasi ini sengaja ditarik dari --tema-warna-utama/
             --tema-warna-muda (lihat resources/scss/app.scss) lewat style=""
             (bukan atribut stop-color="" biasa, supaya var()/color-mix() pasti
             diproses sebagai CSS) — jadi ikut berubah saat tema tampilan
             publik diganti/warnanya diubah lewat Pengaturan Tema. --}}
        <defs>
            <linearGradient id="pitaKiri" gradientUnits="userSpaceOnUse" x1="0" x2="790" y1="0" y2="0">
                <stop offset="0" style="stop-color: var(--tema-warna-utama)" />
                <stop offset=".22" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 80%, white)" />
                <stop offset=".42" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 45%, white)" />
                <stop offset=".62" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 15%, white)" />
                <stop offset="1" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 5%, white)" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="garisTerang" gradientUnits="userSpaceOnUse" x1="700" x2="1440" y1="0" y2="0">
                <stop offset="0" stop-color="#ffffff" stop-opacity=".2" />
                <stop offset=".4" style="stop-color: color-mix(in srgb, var(--tema-warna-muda) 55%, white)" />
                <stop offset="1" style="stop-color: color-mix(in srgb, var(--tema-warna-muda) 85%, white)" />
            </linearGradient>
            <linearGradient id="sapuanKanan" gradientUnits="userSpaceOnUse" x1="880" x2="1440" y1="0" y2="0">
                <stop offset="0" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 20%, white)" />
                <stop offset=".4" style="stop-color: color-mix(in srgb, var(--tema-warna-utama) 60%, white)" />
                <stop offset="1" style="stop-color: var(--tema-warna-utama)" />
            </linearGradient>
        </defs>
        <path fill="url(#pitaKiri)" d="M0,38 C80,58 160,100 236,120 C420,96 600,104 790,132 C600,122 420,120 240,134 C170,150 80,175 0,188 Z" />
        <path fill="url(#garisTerang)" d="M700,142 C960,124 1210,74 1440,12 L1440,200 L700,200 Z" />
        <path fill="url(#sapuanKanan)" d="M880,146 C1100,140 1300,92 1440,40 L1440,200 L880,200 Z" />
        <path class="hero-wave-fill" d="M0,186 C100,172 180,132 240,127 C420,126 700,131 900,146 C1100,160 1300,168 1440,166 L1440,200 L0,200 Z" />
    </svg>
</section>

<section class="layanan-section" id="fitur">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5">
            <h2 class="section-title">Layanan <span>Utama</span></h2>
            <p class="text-muted mb-0">Mendukung tugas dan fungsi BPD sesuai Permendagri Nomor 110 Tahun 2016.</p>
        </div>

        @php
            // Modul tanpa halaman publik (pengawasan, APBDes, produk hukum)
            // datanya hanya bisa dibuka staf setelah masuk.
            $layanan = [
                ['ikon' => 'bi-megaphone-fill', 'judul' => 'Aspirasi dan Pengaduan Warga', 'desk' => 'Sampaikan aspirasi, usulan pembangunan, dan pengaduan pelayanan kepada BPD dengan mudah.', 'tautan' => 'Ajukan Aspirasi', 'url' => route('publik.aspirasi.ajukan')],
                ['ikon' => 'bi-people-fill', 'judul' => 'Musyawarah dan Rapat BPD', 'desk' => 'Informasi jadwal rapat, agenda, dan hasil musyawarah BPD.', 'tautan' => 'Lihat Jadwal', 'url' => route('publik.partisipasi.musdes')],
                ['ikon' => 'bi-bar-chart-fill', 'judul' => 'Pengawasan Pembangunan Desa', 'desk' => 'Dokumentasi kegiatan, temuan lapangan, dan tindak lanjut bersama Pemerintah Desa.', 'tautan' => 'Lihat Data', 'url' => route('login')],
                ['ikon' => 'bi-file-earmark-bar-graph-fill', 'judul' => 'Monitoring APB Desa & Kinerja', 'desk' => 'Informasi APB Desa, RKP Desa, dan realisasi program.', 'tautan' => 'Lihat Data', 'url' => route('login')],
                ['ikon' => 'bi-file-earmark-text-fill', 'judul' => 'Produk Hukum dan Administrasi', 'desk' => 'Akses Peraturan Desa, keputusan BPD, notulen, dan dokumen kelembagaan.', 'tautan' => 'Lihat Dokumen', 'url' => route('login')],
                ['ikon' => 'bi-chat-left-dots-fill', 'judul' => 'Partisipasi Masyarakat', 'desk' => 'Survei kebutuhan warga dan usulan prioritas pembangunan.', 'tautan' => 'Ikut Berpartisipasi', 'url' => route('publik.partisipasi.index')],
            ];
        @endphp

        <div class="row g-3 g-lg-4">
            @foreach ($layanan as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ $item['url'] }}" class="service-card">
                        <span class="service-icon"><i class="bi {{ $item['ikon'] }}"></i></span>
                        <span class="service-body">
                            <span class="service-title">{{ $item['judul'] }}</span>
                            <span class="service-desc">{{ $item['desk'] }}</span>
                            <span class="service-link">{{ $item['tautan'] }}<i class="bi bi-arrow-right ms-2"></i></span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="stats-bar mt-4">
            @foreach ([
                ['ikon' => 'bi-chat-dots-fill', 'nilai' => $totalAspirasiTahunIni, 'label' => 'Aspirasi Masuk Tahun Ini', 'url' => route('publik.aspirasi.ajukan')],
                ['ikon' => 'bi-check-circle-fill', 'nilai' => $totalDitindaklanjuti, 'label' => 'Sedang Ditindaklanjuti', 'url' => route('publik.aspirasi.ajukan')],
                ['ikon' => 'bi-people-fill', 'nilai' => $totalRapat, 'label' => 'Kegiatan Musyawarah dan Rapat', 'url' => route('publik.partisipasi.musdes')],
                ['ikon' => 'bi-building-fill-gear', 'nilai' => $totalPembangunan, 'label' => 'Kegiatan Pembangunan Dipantau', 'url' => route('login'), 'judul' => 'Rinciannya ada di aplikasi staf BPD — masuk untuk melihat'],
                ['ikon' => 'bi-file-earmark-text-fill', 'nilai' => $totalDokumenPublik, 'label' => 'Dokumen Publik Tersedia', 'url' => route('login'), 'judul' => 'Rinciannya ada di aplikasi staf BPD — masuk untuk melihat'],
            ] as $stat)
                <a href="{{ $stat['url'] }}" class="stats-item" @if (($stat['judul'] ?? null)) title="{{ $stat['judul'] }}" @endif>
                    <i class="bi {{ $stat['ikon'] }} stats-icon"></i>
                    <div>
                        <div class="stats-value">{{ $stat['nilai'] }}</div>
                        <div class="stats-label">{{ $stat['label'] }} <i class="bi bi-arrow-right"></i></div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($artikelTerbaru->isNotEmpty())
    <section class="layanan-section">
        <div class="container">
            <div class="text-center mb-4 mb-lg-5">
                <h2 class="section-title">Artikel &amp; <span>Pengumuman Terbaru</span></h2>
                <p class="text-muted mb-0">Informasi dan kegiatan terbaru dari BPD untuk warga.</p>
            </div>

            <div class="row g-4">
                @foreach ($artikelTerbaru as $item)
                    <div class="col-12 col-md-4">
                        <a href="{{ route('publik.artikel.show', $item) }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                            @if ($item->gambarSampulUrl())
                                <img src="{{ $item->gambarSampulUrl() }}" alt="{{ $item->judul }}" class="card-img-top" style="height:10rem;object-fit:cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light" style="height:10rem;">
                                    <i class="bi bi-newspaper fs-1 text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body p-3">
                                <div class="text-muted small mb-1">{{ $item->tanggal_terbit?->translatedFormat('d F Y') }}</div>
                                <h3 class="h6 fw-bold mb-0">{{ $item->judul }}</h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('publik.artikel.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Artikel</a>
            </div>
        </div>
    </section>
@endif

<section class="cta-section">
    <div class="container">
        <div class="cta-aspirasi">
            <svg class="cta-leaf" viewBox="0 0 240 680" preserveAspectRatio="xMaxYMid meet" aria-hidden="true">
                <g transform="translate(240 0) scale(-1 1)">
                    <path d="M30 680 C70 540 60 400 110 260 C140 170 170 90 200 10" fill="none" stroke="currentColor" stroke-width="5" />
                    <use href="#daun" transform="translate(45 600) rotate(-55) scale(1.6)" />
                    <use href="#daun" transform="translate(62 500) rotate(48) scale(1.5)" />
                    <use href="#daun" transform="translate(84 390) rotate(-50) scale(1.6)" />
                    <use href="#daun" transform="translate(110 280) rotate(42) scale(1.4)" />
                    <use href="#daun" transform="translate(140 175) rotate(-45) scale(1.3)" />
                    <use href="#daun" transform="translate(175 80) rotate(35) scale(1.1)" />
                </g>
            </svg>

            <svg class="cta-illustration" viewBox="0 0 230 175" aria-hidden="true">
                <rect x="72" y="8" width="86" height="152" rx="14" fill="#ffffff" style="stroke: var(--tema-warna-utama)" stroke-width="6" />
                <rect x="100" y="16" width="30" height="4" rx="2" style="fill: var(--tema-warna-utama)" />
                <rect x="86" y="34" width="56" height="7" rx="3.5" fill="#dde6e0" />
                <rect x="86" y="48" width="44" height="7" rx="3.5" fill="#dde6e0" />
                <rect x="86" y="62" width="52" height="7" rx="3.5" fill="#dde6e0" />
                <rect x="86" y="76" width="40" height="7" rx="3.5" fill="#dde6e0" />
                <rect x="86" y="90" width="54" height="7" rx="3.5" fill="#dde6e0" />
                <rect x="86" y="112" width="56" height="8" rx="4" fill="#b7dcc0" />
                <rect x="86" y="126" width="40" height="8" rx="4" fill="#b7dcc0" />

                <circle cx="156" cy="62" r="32" style="fill: var(--tema-warna-utama)" stroke="#ffffff" stroke-width="4" />
                <path d="M139 63 L173 47 L164 81 L156 68 Z" fill="#ffffff" />
                <path d="M156 68 L173 47" style="stroke: var(--tema-warna-utama)" stroke-width="2" />

                <path d="M196 14 l2.6 6.4 6.4 2.6 -6.4 2.6 -2.6 6.4 -2.6 -6.4 -6.4 -2.6 6.4 -2.6 z" fill="#7cb342" />
                <circle cx="44" cy="40" r="3" fill="#a5d6a7" />

                <use href="#daun" fill="#81c784" transform="translate(42 166) rotate(-64) scale(.46)" />
                <use href="#daun" fill="#66bb6a" transform="translate(58 166) rotate(-72) scale(.58)" />
                <use href="#daun" fill="#2e7d32" transform="translate(64 166) rotate(-38) scale(.74)" />
                <use href="#daun" fill="#43a047" transform="translate(72 166) rotate(-12) scale(.62)" />
                <use href="#daun" fill="#43a047" transform="translate(160 166) rotate(14) scale(.6)" />
                <use href="#daun" fill="#2e7d32" transform="translate(168 166) rotate(38) scale(.74)" />
                <use href="#daun" fill="#66bb6a" transform="translate(174 166) rotate(70) scale(.56)" />
                <use href="#daun" fill="#81c784" transform="translate(190 166) rotate(62) scale(.46)" />
                <path d="M18 167 H212" style="stroke: var(--tema-warna-utama)" stroke-width="3" stroke-linecap="round" />
            </svg>

            <div class="cta-text">
                <h2>Sampaikan Aspirasi Anda</h2>
                <p class="mb-0">
                    Suara dan masukan Anda sangat berarti untuk kemajuan Desa
                    {{ setting('identitas.nama_desa') }}. Aspirasi akan diteruskan kepada BPD
                    sesuai bidang dan wilayah.
                </p>
            </div>

            <a href="{{ route('publik.aspirasi.ajukan') }}" class="btn btn-primary btn-hero flex-shrink-0">
                <i class="bi bi-send-fill me-2"></i>Ajukan Aspirasi Sekarang<i class="bi bi-arrow-right ms-3"></i>
            </a>
        </div>
    </div>
</section>
@endsection
