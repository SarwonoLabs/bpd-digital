@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted small mb-0">Ringkasan aspirasi & pengaduan BPD Digital.</p>
    </div>
</div>

@if ($statusEskalasiIklan)
    <div class="alert alert-info mb-4">
        <div class="fw-semibold mb-1"><i class="bi bi-megaphone me-1"></i>Iklan Desanta</div>
        <p class="small mb-{{ auth()->user()->isSuperadmin() ? '2' : '0' }}">
            Aplikasi ini tetap gratis dan berfungsi penuh selama belum berlisensi — iklan Desanta
            tampil di halaman staf tiap <strong>{{ $statusEskalasiIklan['menit_admin'] }} menit</strong>,
            dan makin sering seiring umur pemasangan.
            @if ($statusEskalasiIklan['iklan_publik_aktif'])
                Iklan juga sudah tampil di halaman publik desa tiap
                <strong>{{ $statusEskalasiIklan['menit_publik'] }} menit</strong>.
            @else
                Iklan akan mulai tampil juga di halaman publik desa dalam
                <strong>{{ $statusEskalasiIklan['bulan_mulai_publik_dalam'] }} bulan</strong>.
            @endif
        </p>
        @if (auth()->user()->isSuperadmin())
            <a href="{{ route('pengaturan.lisensi') }}" class="alert-link small">Aktifkan Lisensi untuk menghilangkan iklan <i class="bi bi-arrow-right"></i></a>
        @endif
    </div>
@endif

@if ($updateTersedia)
    <div class="alert alert-warning mb-4">
        <div class="fw-semibold mb-1"><i class="bi bi-arrow-up-circle me-1"></i>Update tersedia</div>
        <p class="small mb-0">
            Versi terpasang saat ini <strong>v{{ versi_aplikasi() }}</strong>, versi terbaru
            <strong>v{{ $versiTerbaru }}</strong>. Segera perbarui pemasangan BPD Digital ini
            agar mendapatkan perbaikan dan fitur terbaru.
        </p>
    </div>
@endif

@if (! empty($peringatanKeamanan))
    <div class="alert alert-danger mb-4">
        <div class="fw-semibold mb-1"><i class="bi bi-shield-exclamation me-1"></i>Perhatian keamanan</div>
        <ul class="mb-2 small">
            @foreach ($peringatanKeamanan as $p)
                <li>{{ $p['judul'] }} — {{ $p['keterangan'] }}</li>
            @endforeach
        </ul>
        <a href="{{ route('keamanan.index') }}" class="alert-link small">Buka Keamanan &amp; Audit <i class="bi bi-arrow-right"></i></a>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-3">
        <a href="{{ route('aspirasi.index') }}" class="stat-card">
            <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-inbox"></i></div>
            <div class="stat-value">{{ $totalAspirasi }}</div>
            <div class="stat-label">Total Aspirasi <i class="bi bi-arrow-right"></i></div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="{{ route('aspirasi.index', ['status' => 'berjalan']) }}" class="stat-card">
            <div class="stat-icon bg-warning-subtle text-warning mb-2"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value">{{ $totalBerjalan }}</div>
            <div class="stat-label">Sedang Berjalan <i class="bi bi-arrow-right"></i></div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="{{ route('aspirasi.index', ['status' => \App\Models\Aspirasi::STATUS_SELESAI]) }}" class="stat-card">
            <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value">{{ $totalSelesai }}</div>
            <div class="stat-label">Selesai <i class="bi bi-arrow-right"></i></div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="#tindak-lanjut-terbuka" class="stat-card">
            <div class="stat-icon bg-danger-subtle text-danger mb-2"><i class="bi bi-list-task"></i></div>
            <div class="stat-value">{{ $totalTindakLanjutTerbuka }}</div>
            <div class="stat-label">Tindak Lanjut Terbuka <i class="bi bi-arrow-down"></i></div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="#temuan-menunggu-tanggapan" class="stat-card">
            <div class="stat-icon bg-info-subtle text-info mb-2"><i class="bi bi-cone-striped"></i></div>
            <div class="stat-value">{{ $totalTemuanMenungguTanggapan }}</div>
            <div class="stat-label">{{ auth()->user()->isPemerintahDesa() ? 'Menunggu Tanggapan Anda' : 'Temuan Menunggu Pemdes' }} <i class="bi bi-arrow-down"></i></div>
        </a>
    </div>
    @if (auth()->user()->isPengurusInti())
        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('anggaran.index').'#program-anggaran' }}" class="stat-card">
                <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-bar-chart-line"></i></div>
                <div class="stat-value">{{ $totalProgramMenungguVerifikasi }}</div>
                <div class="stat-label">Realisasi Menunggu Verifikasi <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    @endif
    @unless (auth()->user()->isPemerintahDesa())
        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('usulan-pembangunan.index', ['status' => \App\Models\UsulanPembangunan::STATUS_DITERIMA]) }}" class="stat-card">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-signpost-split"></i></div>
                <div class="stat-value">{{ $totalUsulanPembangunanBaru }}</div>
                <div class="stat-label">Usulan Pembangunan Baru <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    @endunless
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="stat-card h-100">
            <h2 class="h6 fw-bold mb-3">Status Aspirasi</h2>
            <canvas id="grafikStatusAspirasi" height="220"></canvas>
            <script id="dataStatusAspirasi" type="application/json">{{ $dataGrafik->toJson() }}</script>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Aspirasi Terbaru</h2>
                <a href="{{ route('aspirasi.index') }}" class="small">Lihat semua</a>
            </div>
            @forelse ($terbaru as $item)
                <a href="{{ route('aspirasi.show', $item) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none text-body border-bottom">
                    <div class="pe-2">
                        <div class="fw-semibold small">{{ $item->judul }}</div>
                        <div class="text-muted small">{{ $item->nomor_tiket }} &middot; {{ $item->kategori->nama }}</div>
                    </div>
                    <span class="status-badge status-{{ $item->status }} flex-shrink-0">{{ $item->labelStatus() }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Belum ada aspirasi yang masuk.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Agenda Rapat Mendatang</h2>
                <a href="{{ route('rapat.kalender') }}" class="small">Lihat kalender</a>
            </div>
            @forelse ($rapatMendatang as $item)
                <a href="{{ route('rapat.show', $item) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none text-body border-bottom">
                    <div class="pe-2">
                        <div class="fw-semibold small">{{ $item->judul }}</div>
                        <div class="text-muted small">{{ $item->tanggal->translatedFormat('d M Y') }} &middot; {{ $item->lokasi }}</div>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis flex-shrink-0">{{ $item->labelJenis() }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Tidak ada rapat dalam 7 hari ke depan.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="stat-card h-100" id="tindak-lanjut-terbuka">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Tindak Lanjut Belum Selesai</h2>
                <a href="{{ route('rapat.index') }}" class="small">Lihat semua rapat</a>
            </div>
            @forelse ($tindakLanjutTerbuka as $item)
                <a href="{{ route('rapat.show', $item->rapat) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none text-body border-bottom">
                    <div class="pe-2">
                        <div class="fw-semibold small">{{ $item->deskripsi }}</div>
                        <div class="text-muted small">
                            {{ $item->namaPenanggungJawab() }}
                            @if ($item->tenggat)
                                &middot; <span class="{{ $item->terlambat() ? 'text-danger fw-semibold' : '' }}">Tenggat {{ $item->tenggat->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <span class="status-badge status-{{ $item->status }} flex-shrink-0">{{ $item->labelStatus() }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Tidak ada tindak lanjut yang terbuka.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="stat-card" id="temuan-menunggu-tanggapan">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">
                    {{ auth()->user()->isPemerintahDesa() ? 'Temuan Menunggu Tanggapan Anda' : 'Temuan Menunggu Tanggapan Pemdes' }}
                </h2>
                <a href="{{ route('pengawasan.index') }}" class="small">Lihat semua kegiatan</a>
            </div>
            @forelse ($temuanMenungguTanggapan as $item)
                <a href="{{ route('pengawasan.temuan', [$item->kegiatan, $item]) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none text-body border-bottom">
                    <div class="pe-2">
                        <div class="fw-semibold small">{{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}</div>
                        <div class="text-muted small">{{ $item->kegiatan->nama }} &middot; {{ $item->kegiatan->lokasi }}</div>
                    </div>
                    <span class="status-badge status-menunggu_tanggapan flex-shrink-0">Menunggu</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Tidak ada temuan yang menunggu tanggapan.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Dokumen Akan/Sudah Kedaluwarsa</h2>
                <a href="{{ route('administrasi.index') }}" class="small">Lihat register</a>
            </div>
            @forelse ($produkHukumKedaluwarsa as $item)
                <a href="{{ route('administrasi.produk-hukum.show', $item) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none text-body border-bottom">
                    <div class="pe-2">
                        <div class="fw-semibold small">{{ $item->judul }}</div>
                        <div class="text-muted small">{{ $item->labelJenis() }}</div>
                    </div>
                    <span class="small flex-shrink-0 {{ $item->sudahKedaluwarsa() ? 'text-danger fw-semibold' : 'text-warning-emphasis fw-semibold' }}">
                        {{ $item->sudahKedaluwarsa() ? 'Lewat' : 'Sampai' }} {{ $item->masa_berlaku_sampai->translatedFormat('d M Y') }}
                    </span>
                </a>
            @empty
                <p class="text-muted small mb-0">Tidak ada dokumen yang masa berlakunya akan habis dalam 30 hari ke depan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script nonce="{{ csp_nonce() }}">window.muatGrafikDashboard();</script>
@endsection
