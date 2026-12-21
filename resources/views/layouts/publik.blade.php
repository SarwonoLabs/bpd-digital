<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ gambar_pengaturan('identitas.favicon', 'assets/images/logo-bpd.png') }}">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    {{-- Tema publik non-Default bisa mengubah warna tampilan tanpa build ulang
         aset — lihat resources/scss/app.scss (:root --tema-warna-utama/-muda)
         & App\Support\TemaService. Tema Default tidak punya opsi warna ini,
         jadi tidak menimpa apa-apa di sini. --}}
    @php($opsiWarnaTema = collect(\App\Support\TemaService::aktif()['pengaturan'] ?? [])->pluck('key')->intersect(['warna_utama', 'warna_muda']))
    @if ($opsiWarnaTema->isNotEmpty())
        <style nonce="{{ csp_nonce() }}">
            :root {
                @if ($opsiWarnaTema->contains('warna_utama'))--tema-warna-utama: {{ tema_opsi('warna_utama') }};@endif
                @if ($opsiWarnaTema->contains('warna_muda'))--tema-warna-muda: {{ tema_opsi('warna_muda') }};@endif
            }
        </style>
    @endif
</head>
<body>
    {{-- Di beranda navbar transparan di atas hero (gambar penuh sampai ke
         atas), lalu berubah putih saat halaman digulir — lihat app.js. --}}
    <nav class="navbar navbar-expand-lg public-navbar {{ request()->routeIs('beranda') ? 'fixed-top navbar-overlay' : 'sticky-top' }}">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 py-1" href="{{ route('beranda') }}">
                <img src="{{ gambar_pengaturan('identitas.logo_bpd', 'assets/images/logo-bpd.png') }}" alt="Logo BPD" class="brand-logo">
                <span class="brand-name">BPD Digital</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPublik">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
                            <i class="bi bi-house-door-fill me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('publik.struktur') ? 'active' : '' }}" href="{{ route('publik.struktur') }}"><i class="bi bi-diagram-3 me-1"></i>Struktur</a></li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('publik.artikel.*') ? 'active' : '' }}" href="{{ route('publik.artikel.index') }}">
                            <i class="bi bi-newspaper me-1"></i>Artikel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('publik.partisipasi.*') ? 'active' : '' }}" href="{{ route('publik.partisipasi.index') }}">
                            <i class="bi bi-people me-1"></i>Partisipasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('publik.aspirasi.cek-status*') ? 'active' : '' }}" href="{{ route('publik.aspirasi.cek-status') }}">
                            <i class="bi bi-search me-1"></i>Cek Status Aspirasi
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary btn-nav-cta" href="{{ route('publik.aspirasi.ajukan') }}">
                            <i class="bi bi-send me-2"></i>Ajukan Aspirasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('publik.panduan') ? 'active' : '' }}" href="{{ route('publik.panduan') }}" title="Panduan">
                            <i class="bi bi-question-circle"></i><span class="d-lg-none ms-1">Panduan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-staf" href="{{ route('login') }}" title="Masuk Staf">
                            <i class="bi bi-person-lock"></i><span class="d-lg-none ms-1">Masuk Staf</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @if (session('sukses') || session('gagal'))
        <div class="flash-wrap container">
            @if (session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if (session('gagal'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('gagal') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @php($tautanFooter = \App\Models\TautanFooter::urut()->get())
    <footer class="public-footer {{ request()->routeIs('beranda') ? '' : 'mt-5' }}">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col footer-col-brand">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ gambar_pengaturan('identitas.logo_bpd', 'assets/images/logo-bpd.png') }}" alt="Logo BPD" class="brand-logo-footer">
                        <span class="d-flex flex-column lh-sm">
                            <span class="fw-bold text-white fs-5">BPD DIGITAL</span>
                            <span class="fw-semibold text-white text-uppercase small">Desa {{ setting('identitas.nama_desa') }}</span>
                            <span class="text-white-50 text-uppercase small">Kecamatan {{ setting('identitas.kecamatan') }}</span>
                            <span class="text-white-50 text-uppercase small">Kabupaten {{ setting('identitas.kabupaten') }}</span>
                        </span>
                    </div>
                    <p class="footer-tagline mb-0">{{ setting('identitas.tagline') }}</p>
                </div>

                <div class="footer-col">
                    <h6 class="footer-heading">Menu</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li><a href="{{ route('publik.struktur') }}">Struktur BPD</a></li>
                        <li><a href="{{ route('publik.artikel.index') }}">Artikel</a></li>
                        <li><a href="{{ route('publik.partisipasi.index') }}">Partisipasi Masyarakat</a></li>
                        <li><a href="{{ route('publik.aspirasi.cek-status') }}">Cek Status Aspirasi</a></li>
                        <li><a href="{{ route('publik.panduan') }}">Panduan</a></li>
                        <li><a href="{{ route('login') }}">Masuk Staf</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h6 class="footer-heading">Kontak</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li class="d-flex gap-2"><i class="bi bi-geo-alt-fill"></i><span>{{ setting('identitas.alamat') }}</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-envelope-fill"></i><span>{{ setting('identitas.email') }}</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-clock"></i><span>{{ setting('identitas.jam_layanan') }}</span></li>
                    </ul>
                </div>

                @if ($tautanFooter->isNotEmpty())
                    <div class="footer-col">
                        <h6 class="footer-heading">Tautan Lainnya</h6>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                            @foreach ($tautanFooter as $tautan)
                                <li><a href="{{ $tautan->url }}" target="_blank" rel="noopener">{{ $tautan->label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="footer-col footer-col-logo">
                    <img src="{{ gambar_pengaturan('identitas.logo_purbalingga', 'assets/images/logo-purbalingga.png') }}" alt="Logo Kabupaten {{ setting('identitas.kabupaten') }}" class="footer-kabupaten-logo">
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">&copy; {{ now()->year }} BPD Digital Desa {{ setting('identitas.nama_desa') }}. Seluruh hak cipta dilindungi.</p>
                <p class="mb-0">
                    Dikembangkan oleh <a href="https://desanta.id" target="_blank" rel="noopener" class="text-white fw-semibold">desanta.id</a>
                    <span class="text-white-50">&middot; v{{ versi_aplikasi() }}</span>
                </p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
