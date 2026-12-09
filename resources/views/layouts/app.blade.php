<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ gambar_pengaturan('identitas.favicon', 'assets/images/logo-bpd.png') }}">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="app-wrapper">
        <div class="sidebar-backdrop"></div>

        <aside class="app-sidebar">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <img src="{{ gambar_pengaturan('identitas.logo_bpd', 'assets/images/logo-bpd.png') }}" alt="Logo BPD" style="height:2rem;width:auto;">
                BPD Digital
            </a>

            <nav class="sidebar-nav">
                @foreach (\App\Support\Menu::untuk(auth()->user()) as $grup)
                    @if ($grup['judul'])
                        <div class="sidebar-heading">{{ $grup['judul'] }}</div>
                    @endif
                    @foreach ($grup['item'] as $item)
                        <a href="{{ route($item['rute']) }}" class="nav-link {{ request()->routeIs(...$item['aktif']) ? 'active' : '' }}">
                            <i class="bi {{ $item['ikon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            @if ($item['peringatan'] ?? false)
                                <span class="badge rounded-pill bg-danger ms-auto" title="Belum berlisensi">!</span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="sidebar-footer">
                <a href="https://desanta.id" target="_blank" rel="noopener">
                    <i class="bi bi-code-slash me-1"></i>Dikembangkan oleh desanta.id
                </a>
                <div class="small text-muted mt-1">BPD Digital v{{ versi_aplikasi() }}</div>
            </div>
        </aside>

        <div class="app-main-wrap">
            <header class="app-topbar">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-sidebar-toggle aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('beranda') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i>Lihat Halaman Publik
                    </a>

                    <span class="badge text-bg-light border d-none d-sm-inline-flex align-items-center">
                        {{ auth()->user()->labelRole() }}
                    </span>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-light d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (auth()->user()->fotoUrl())
                                <img src="{{ auth()->user()->fotoUrl() }}" alt="" class="rounded-circle" style="width:1.75rem;height:1.75rem;object-fit:cover;">
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-semibold" style="width:1.75rem;height:1.75rem;font-size:.75rem;">
                                    {{ auth()->user()->inisial() }}
                                </span>
                            @endif
                            <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i class="bi bi-person-circle me-2"></i>Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-main">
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

                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
