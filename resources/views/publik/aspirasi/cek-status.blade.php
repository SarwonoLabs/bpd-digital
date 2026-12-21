@extends('layouts.publik')

@section('title', 'Cek Status Aspirasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Cek Status Aspirasi</h1>
                    <p class="text-muted small mb-4">
                        Masukkan nomor tiket dan kode akses yang diberikan saat Anda mengajukan aspirasi.
                    </p>

                    <form method="POST" action="{{ route('publik.aspirasi.cek-status.hasil') }}" novalidate>
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="nomor_tiket" class="form-label">Nomor Tiket</label>
                                <input type="text" class="form-control @error('nomor_tiket') is-invalid @enderror" id="nomor_tiket" name="nomor_tiket" value="{{ old('nomor_tiket') }}" placeholder="ASP-202610-0001" required>
                                @error('nomor_tiket')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="token" class="form-label">Kode Akses</label>
                                <input type="text" class="form-control @error('token') is-invalid @enderror" id="token" name="token" value="{{ old('token') }}" required>
                                @error('token')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <x-recaptcha saklar="keamanan.recaptcha_cek_status" />

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Cek Status
                        </button>
                    </form>
                </div>
            </div>

            @isset($tidakDitemukan)
                @if ($tidakDitemukan)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Nomor tiket atau kode akses tidak cocok. Periksa kembali penulisannya.
                    </div>
                @elseif ($aspirasi)
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <div class="text-muted small text-uppercase">{{ $aspirasi->nomor_tiket }}</div>
                                    <h2 class="h5 fw-bold mb-0">{{ $aspirasi->judul }}</h2>
                                </div>
                                <span class="status-badge status-{{ $aspirasi->status }}">{{ $aspirasi->labelStatus() }}</span>
                            </div>

                            <dl class="row small mb-4">
                                <dt class="col-sm-3 text-muted fw-normal">Kategori</dt>
                                <dd class="col-sm-9">{{ $aspirasi->kategori->nama }}</dd>
                                <dt class="col-sm-3 text-muted fw-normal">Diajukan</dt>
                                <dd class="col-sm-9">{{ $aspirasi->created_at->translatedFormat('d F Y, H:i') }}</dd>
                            </dl>

                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="Foto pendukung aspirasi" class="img-fluid rounded-3 mb-4" style="max-height: 320px; object-fit: cover;">
                            @endif

                            <h3 class="h6 fw-bold mb-3">Riwayat Tindak Lanjut</h3>
                            <div class="timeline">
                                @foreach ($aspirasi->riwayat as $baris)
                                    <div class="timeline-item">
                                        <div class="d-flex justify-content-between flex-wrap gap-1">
                                            <span class="fw-semibold small">{{ $baris->labelStatus() }}</span>
                                            <span class="text-muted small">{{ $baris->created_at->translatedFormat('d M Y, H:i') }}</span>
                                        </div>
                                        @if ($baris->catatan)
                                            <p class="small text-muted mb-0 mt-1">{{ $baris->catatan }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endisset
        </div>
    </div>
</div>
@endsection
