@extends('layouts.app')

@section('title', 'Keamanan & Audit')

@section('content')
@php
    $lolos = collect($periksa)->where('aman', true)->count();
    $total = count($periksa);
    $persen = persen($lolos, $total, 0);
    $warnaSkor = $persen >= 85 ? 'success' : ($persen >= 60 ? 'warning' : 'danger');
@endphp

<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Keamanan &amp; Audit</h1>
    <p class="text-muted small mb-0">Daftar periksa konfigurasi, perlindungan formulir, dan jejak audit aplikasi — khusus Superadmin.</p>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="stat-icon bg-{{ $warnaSkor }}-subtle text-{{ $warnaSkor }} mb-2"><i class="bi bi-shield-check"></i></div>
            <div class="stat-value">{{ $persen }}%</div>
            <div class="stat-label">Skor Keamanan ({{ $lolos }}/{{ $total }} lolos)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="stat-icon bg-{{ $statistik['gagal_24jam'] > 20 ? 'danger' : 'secondary' }}-subtle text-{{ $statistik['gagal_24jam'] > 20 ? 'danger' : 'secondary' }} mb-2"><i class="bi bi-person-x-fill"></i></div>
            <div class="stat-value">{{ number_format($statistik['gagal_24jam']) }}</div>
            <div class="stat-label">Gagal masuk 24 jam ({{ number_format($statistik['gagal_7hari']) }} dalam 7 hari)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="stat-icon bg-{{ $statistik['terkunci'] > 0 ? 'warning' : 'secondary' }}-subtle text-{{ $statistik['terkunci'] > 0 ? 'warning' : 'secondary' }} mb-2"><i class="bi bi-lock-fill"></i></div>
            <div class="stat-value">{{ number_format($statistik['terkunci']) }}</div>
            <div class="stat-label">Akun terkunci</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="stat-icon bg-{{ $statistik['kritis_7hari'] > 0 ? 'danger' : 'secondary' }}-subtle text-{{ $statistik['kritis_7hari'] > 0 ? 'danger' : 'secondary' }} mb-2"><i class="bi bi-exclamation-octagon-fill"></i></div>
            <div class="stat-value">{{ number_format($statistik['kritis_7hari']) }}</div>
            <div class="stat-label">Peristiwa kritis 7 hari</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Daftar periksa --}}
    <div class="col-lg-6">
        <div class="stat-card mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Daftar Periksa Keamanan</h2>
                <span class="badge text-bg-{{ $warnaSkor }}">{{ $lolos }}/{{ $total }}</span>
            </div>

            @foreach ($periksa as $p)
                <div class="d-flex align-items-start gap-2 py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                    <i class="bi {{ $p['aman'] ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger' }} mt-1"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $p['judul'] }}@if (! $p['aman'] && $p['kritis']) <span class="badge text-bg-danger ms-1">Kritis</span>@endif</div>
                        <div class="small text-muted">{{ $p['keterangan'] }}</div>
                        @unless ($p['aman'])
                            <div class="alert alert-warning py-2 px-2 mt-2 mb-0 small">{{ $p['saran'] }}</div>
                        @endunless
                    </div>
                </div>
            @endforeach
        </div>

        @if ($akunTerkunci->isNotEmpty())
            <div class="stat-card mb-3 border-warning">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-lock me-1"></i>Akun Terkunci Sementara</h2>
                @foreach ($akunTerkunci as $u)
                    <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $u->name }}</div>
                            <div class="small text-muted">{{ $u->email }} &middot; gagal {{ $u->percobaan_gagal }}x &middot; terbuka {{ $u->sisaMenitTerkunci() }} menit lagi</div>
                        </div>
                        <form method="POST" action="{{ route('keamanan.buka-kunci', $u) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">Buka</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pengaturan --}}
    <div class="col-lg-6">
        <form method="POST" action="{{ route('keamanan.simpan') }}" class="stat-card mb-3">
            @csrf @method('PUT')

            <h2 class="h6 fw-bold mb-2 d-flex align-items-center gap-2">
                <span><i class="bi bi-robot me-1"></i>Verifikasi reCAPTCHA</span>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width:1.6rem;height:1.6rem" data-bs-toggle="modal" data-bs-target="#panduanRecaptcha" aria-label="Panduan mendapatkan kunci reCAPTCHA" title="Cara mendapatkan kunci">
                    <i class="bi bi-question-lg"></i>
                </button>
            </h2>
            <p class="text-muted small">
                reCAPTCHA menahan robot yang menebak kata sandi atau membanjiri formulir. Dapatkan kunci di
                <a href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">google.com/recaptcha</a>
                — pilih <strong>reCAPTCHA v2</strong> ("Saya bukan robot").
            </p>

            <div class="mb-3">
                <label class="form-label small" for="recaptcha_site_key">Kunci Situs</label>
                <input type="text" name="recaptcha_site_key" id="recaptcha_site_key" autocomplete="off" data-lpignore="true" data-1p-ignore maxlength="255" placeholder="6Lxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
                       class="form-control font-monospace @error('recaptcha_site_key') is-invalid @enderror"
                       value="{{ old('recaptcha_site_key', setting('keamanan.recaptcha_site_key')) }}">
                @error('recaptcha_site_key')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label small" for="recaptcha_secret_key">Kunci Rahasia</label>
                <x-password-input name="recaptcha_secret_key" :value="setting('keamanan.recaptcha_secret_key')" autocomplete="new-password" data-lpignore="true" data-1p-ignore maxlength="255" class="form-control font-monospace" />
                <div class="form-text">Disimpan di server dan tidak pernah ditampilkan ke pengunjung.</div>
            </div>

            <div class="border-top pt-3 mb-3">
                <div class="fw-semibold small mb-2">Terapkan pada formulir:</div>
                @foreach ($saklarRecaptcha as $s)
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="{{ $s['medan'] }}" id="{{ $s['medan'] }}" value="1" @checked($s['aktif'])>
                        <label class="form-check-label small" for="{{ $s['medan'] }}">{{ $s['label'] }}</label>
                    </div>
                @endforeach
            </div>

            @unless ($recaptchaTerkonfigurasi)
                <div class="alert alert-secondary py-2 small">
                    <i class="bi bi-info-circle me-1"></i>
                    Saklar tidak berpengaruh sebelum kedua kunci terisi — disengaja agar pengguna
                    tidak terkunci dari formulir karena salah konfigurasi.
                </div>
            @endunless

            <h2 class="h6 fw-bold mb-2 mt-4"><i class="bi bi-journal-text me-1"></i>Kebijakan Log</h2>
            <label class="form-label small" for="simpan_log_hari">Lama Penyimpanan Jejak Audit</label>
            <div class="input-group mb-1" style="max-width:220px">
                <input type="number" name="simpan_log_hari" id="simpan_log_hari" min="7" max="1095" required
                       class="form-control @error('simpan_log_hari') is-invalid @enderror"
                       value="{{ old('simpan_log_hari', setting('keamanan.simpan_log_hari', 90)) }}">
                <span class="input-group-text">hari</span>
                @error('simpan_log_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-text mb-3">Log yang lebih lama dihapus otomatis tiap minggu oleh penjadwal.</div>

            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Simpan Pengaturan Keamanan</button>
        </form>

        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Perlindungan yang Selalu Aktif</h2>
            @foreach ([
                ['bi-key', 'Kata sandi di-hash bcrypt', 'Kata sandi tidak pernah disimpan dalam bentuk asli.'],
                ['bi-shield-slash', 'Perlindungan CSRF', 'Setiap formulir memuat token sekali pakai.'],
                ['bi-code-slash', 'Content-Security-Policy ber-nonce', 'Skrip sisipan tanpa nonce ditolak peramban.'],
                ['bi-database-lock', 'Kueri berparameter', 'Eloquent menutup celah SQL injection.'],
                ['bi-window-stack', 'Anti-clickjacking', 'Halaman tidak dapat dibingkai situs lain.'],
                ['bi-speedometer', 'Batas laju', 'Login dan formulir publik dibatasi per menit per IP.'],
                ['bi-lock', 'Penguncian akun', 'Akun terkunci sementara setelah percobaan masuk gagal beruntun.'],
                ['bi-file-earmark-lock', 'Unggahan aman', 'Tipe berkas diperiksa dari isinya, gambar dibuat ulang, disimpan privat.'],
            ] as [$ikon, $judul, $keterangan])
                <div class="d-flex align-items-start gap-2 py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                    <i class="bi {{ $ikon }} text-success mt-1"></i>
                    <div>
                        <div class="fw-semibold small">{{ $judul }}</div>
                        <div class="small text-muted">{{ $keterangan }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Jejak audit --}}
<div class="stat-card mt-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h6 fw-bold mb-0">Jejak Audit <span class="small text-muted fw-normal">({{ number_format($statistik['total_log']) }} baris)</span></h2>
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <input type="search" name="cari" class="form-control form-control-sm" style="width:170px" placeholder="Nama / IP..." value="{{ request('cari') }}">
            <select name="peristiwa" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                <option value="">Semua peristiwa</option>
                @foreach ($daftarPeristiwa as $kode => $label)
                    <option value="{{ $kode }}" @selected(request('peristiwa') === $kode)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="tingkat" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                <option value="">Semua tingkat</option>
                <option value="kritis" @selected(request('tingkat') === 'kritis')>Kritis</option>
                <option value="peringatan" @selected(request('tingkat') === 'peringatan')>Peringatan</option>
                <option value="info" @selected(request('tingkat') === 'info')>Info</option>
            </select>
            <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
        </form>
    </div>

    @forelse ($log as $l)
        <div class="border rounded-3 p-2 px-3 mb-2">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <span class="badge text-bg-{{ $l->tingkat_warna }}">{{ $l->peristiwa_label }}</span>
                    <span class="small ms-1">{{ $l->keterangan }}</span>
                </div>
                <div class="small text-muted text-nowrap">{{ $l->created_at->translatedFormat('d M Y H:i:s') }}</div>
            </div>
            <div class="small text-muted mt-1">
                {{ $l->user?->name ?? $l->nama_pengguna ?? 'Tanpa pelaku (publik/penjadwal)' }}
                @if ($l->user) ({{ $l->user->labelRole() }}) @endif
                &middot; <span class="font-monospace">{{ $l->ip ?? '-' }}</span> &middot; {{ $l->peramban_singkat }}
            </div>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada catatan aktivitas yang cocok.</p>
    @endforelse

    <div class="mt-3">{{ $log->links() }}</div>
</div>

<div class="stat-card mt-3">
    <h2 class="h6 fw-bold mb-2">Pemeliharaan Log</h2>
    <form method="POST" action="{{ route('keamanan.log.bersihkan') }}" class="row g-2 align-items-end"
          data-konfirmasi="Hapus jejak audit sebelum tanggal tersebut? Log yang terhapus tidak dapat dipulihkan.">
        @csrf @method('DELETE')
        <div class="col-sm-4">
            <label class="form-label small" for="sebelum">Hapus log sebelum tanggal</label>
            <input type="date" name="sebelum" id="sebelum" required
                   class="form-control form-control-sm @error('sebelum') is-invalid @enderror"
                   max="{{ today()->subDay()->toDateString() }}"
                   value="{{ old('sebelum', today()->subDays((int) setting('keamanan.simpan_log_hari', 90))->toDateString()) }}">
            @error('sebelum')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-sm-8">
            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Bersihkan Log Lama</button>
            <span class="small text-muted ms-2">Simpan secukupnya untuk menelusuri insiden sebelum membersihkan.</span>
        </div>
    </form>
</div>
{{-- Panduan mendapatkan kunci reCAPTCHA --}}
<div class="modal fade" id="panduanRecaptcha" tabindex="-1" aria-labelledby="judulPanduanRecaptcha" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h6 fw-bold" id="judulPanduanRecaptcha"><i class="bi bi-question-circle me-1"></i>Cara Mendapatkan Kunci reCAPTCHA</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="text-muted">
                    Kunci reCAPTCHA berasal dari <strong>Google</strong>, bukan dari aplikasi ini. Gratis, dan butuh
                    akun Google (Gmail). Ada dua kunci: <strong>Kunci Situs</strong> (site key) yang tampil di formulir,
                    dan <strong>Kunci Rahasia</strong> (secret key) yang hanya dipakai server.
                </p>
                <ol class="ps-3">
                    <li class="mb-2">Buka <a href="https://www.google.com/recaptcha/admin/create" target="_blank" rel="noopener">google.com/recaptcha/admin/create</a> lalu masuk dengan akun Google.</li>
                    <li class="mb-2">Isi <strong>Label</strong> dengan nama bebas, misalnya <em>BPD Digital Desa {{ setting('identitas.nama_desa') }}</em>.</li>
                    <li class="mb-2">Pada <strong>Jenis reCAPTCHA</strong> pilih <strong>Challenge (v2)</strong>, lalu pilih <strong>Kotak centang "Saya bukan robot"</strong>. Jenis lain (v3, Enterprise) tidak cocok dengan aplikasi ini.</li>
                    <li class="mb-2">
                        Pada <strong>Domain</strong> isi alamat situs tanpa <code>https://</code> dan tanpa garis miring, misalnya
                        <code>{{ parse_url(config('app.url'), PHP_URL_HOST) }}</code>.
                        Untuk uji coba di komputer sendiri tambahkan juga <code>localhost</code>. Satu domain per baris.
                    </li>
                    <li class="mb-2">Centang persetujuan layanan, lalu klik <strong>Kirim</strong>.</li>
                    <li class="mb-2">
                        Google menampilkan dua kunci. Salin <strong>Site Key</strong> ke kolom <em>Kunci Situs</em> dan
                        <strong>Secret Key</strong> ke kolom <em>Kunci Rahasia</em> di halaman ini.
                    </li>
                    <li class="mb-2">Nyalakan saklar pada formulir yang ingin dilindungi, lalu klik <strong>Simpan Pengaturan Keamanan</strong>.</li>
                </ol>

                <div class="alert alert-info py-2 mb-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Kunci Situs biasanya berawalan <code>6L</code> dan panjangnya sekitar 40 karakter. Bila kolom berisi
                    alamat email atau hal lain, itu isian otomatis browser — hapus lalu tempel kunci dari Google.
                </div>
                <div class="alert alert-warning py-2 mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Bila domain situs berubah (misalnya pindah ke domain desa), tambahkan domain baru di pengaturan
                    reCAPTCHA Google, atau widget tidak akan muncul. Jangan membagikan Kunci Rahasia kepada siapa pun.
                </div>
            </div>
            <div class="modal-footer">
                <a href="https://www.google.com/recaptcha/admin/create" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                    Buka Google reCAPTCHA <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
