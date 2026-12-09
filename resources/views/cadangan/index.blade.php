@extends('layouts.app')

@section('title', 'Cadangan Data')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Cadangan Data</h1>
    <p class="text-muted small mb-0">Salinan lengkap basis data dalam bentuk berkas .sql — khusus Superadmin.</p>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="stat-card mb-3">
            <h2 class="h6 fw-bold mb-2"><i class="bi bi-database-down me-1"></i>Buat Cadangan Baru</h2>

            @if ($didukung)
                <form method="POST" action="{{ route('cadangan.buat') }}"
                      data-konfirmasi="Buat cadangan basis data sekarang? Aplikasi dapat terasa lebih lambat beberapa detik.">
                    @csrf
                    <p class="text-muted small">
                        Seluruh {{ $jumlahTabel }} tabel disalin apa adanya — aspirasi, rapat, anggaran, produk hukum,
                        pengaturan, sampai akun pengguna. Berkas dapat dipulihkan dengan perintah <code>mysql</code>
                        atau lewat phpMyAdmin.
                    </p>
                    <label class="form-label small" for="catatan">Catatan <span class="text-muted">(opsional)</span></label>
                    <input type="text" name="catatan" id="catatan" maxlength="150" value="{{ old('catatan') }}"
                           class="form-control @error('catatan') is-invalid @enderror"
                           placeholder="Misalnya: sebelum pergantian periode BPD">
                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text mb-3">Dicatat di dalam berkas agar mudah dikenali kemudian.</div>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-database-down me-1"></i>Buat Cadangan</button>
                </form>
            @else
                <div class="alert alert-warning small mb-0">
                    Pencadangan dari aplikasi hanya mendukung basis data MySQL/MariaDB.
                </div>
            @endif
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Cadangan Tersimpan</h2>
                @if ($daftar !== [])
                    <span class="small text-muted">{{ count($daftar) }} berkas &middot; {{ ukuran_terbaca($totalUkuran) }}</span>
                @endif
            </div>

            @forelse ($daftar as $berkas)
                <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <div>
                        <div class="font-monospace small fw-semibold text-break">{{ $berkas['nama'] }}</div>
                        <div class="small text-muted">
                            {{ $berkas['dibuat']->translatedFormat('d M Y H:i') }} &middot; {{ $berkas['dibuat']->diffForHumans() }}
                            &middot; {{ ukuran_terbaca($berkas['ukuran']) }}
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('cadangan.unduh', $berkas['nama']) }}" class="btn btn-sm btn-outline-primary" title="Unduh ke komputer Anda">
                            <i class="bi bi-download"></i>
                        </a>
                        <form method="POST" action="{{ route('cadangan.hapus', $berkas['nama']) }}"
                              data-konfirmasi="Hapus cadangan ini dari server? Tidak dapat dikembalikan.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus dari server"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada cadangan. Buat yang pertama sebelum melakukan perubahan besar.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card mb-3 border-warning-subtle">
            <h2 class="h6 fw-bold mb-2"><i class="bi bi-shield-exclamation text-warning-emphasis me-1"></i>Simpan di Luar Server</h2>
            <p class="small text-muted">
                Cadangan yang hanya tersimpan di server yang sama tidak menolong bila server rusak, hilang, atau terkena ransomware.
            </p>
            <p class="small text-muted mb-0">
                Unduh berkas secara berkala dan simpan di tempat lain: flashdisk, harddisk eksternal, atau penyimpanan awan.
                Berkas memuat <strong>hash kata sandi</strong> — simpan di tempat yang aman dan jangan dibagikan.
            </p>
        </div>

        <div class="stat-card mb-3">
            <h2 class="h6 fw-bold mb-2">Cara Memulihkan</h2>
            <p class="small text-muted">Lewat terminal pada server:</p>
            <pre class="bg-light border rounded p-2 small mb-2"><code>mysql -u root -p {{ config('database.connections.mysql.database') }} &lt; cadangan-xxxx.sql</code></pre>
            <p class="small text-muted mb-0">
                Atau buka phpMyAdmin, pilih basis datanya, lalu gunakan menu <strong>Import</strong>.
            </p>
        </div>

        <div class="stat-card">
            <h2 class="h6 fw-bold mb-2">Penjadwalan Otomatis</h2>
            <p class="small text-muted">
                Cadangan harian pukul 01:30 (menyisakan 7 berkas terbaru) sudah terdaftar di penjadwal.
                Aktifkan dengan satu entri cron pada server:
            </p>
            <pre class="bg-light border rounded p-2 small mb-2"><code>* * * * * cd /path/ke/bpd-digital &amp;&amp; php artisan schedule:run</code></pre>
            <p class="small text-muted mb-0">Manual: <code>php artisan db:cadangkan --sisakan=7</code></p>
        </div>
    </div>
</div>
@endsection
