@extends('layouts.app')

@section('title', $usulan->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('usulan-pembangunan.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $usulan->kategori }}</span>
                    <h1 class="h5 fw-bold mb-0">{{ $usulan->judul }}</h1>
                </div>
                <span class="status-badge status-{{ $usulan->status }}">{{ $usulan->labelStatus() }}</span>
            </div>

            <dl class="row small mb-3">
                <dt class="col-sm-3 text-muted fw-normal">Dusun</dt>
                <dd class="col-sm-9">{{ $usulan->dusun }}</dd>
                <dt class="col-sm-3 text-muted fw-normal">Diajukan</dt>
                <dd class="col-sm-9">{{ $usulan->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                <dt class="col-sm-3 text-muted fw-normal">Pengusul</dt>
                <dd class="col-sm-9">{{ $usulan->nama_pengusul ?: 'Tidak disebutkan' }}</dd>
                <dt class="col-sm-3 text-muted fw-normal">Kontak</dt>
                <dd class="col-sm-9">{{ $usulan->kontak_pengusul ?: '—' }}</dd>
            </dl>

            <h2 class="h6 fw-bold mb-2">Deskripsi</h2>
            <p class="small mb-0" style="white-space: pre-line">{{ $usulan->deskripsi }}</p>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Catatan BPD</h2>

            @if ($usulan->catatan_bpd)
                <p class="small mb-3" style="white-space: pre-line">{{ $usulan->catatan_bpd }}</p>
            @else
                <p class="text-muted small mb-3">Belum ada catatan.</p>
            @endif

            @if ($bolehUbah)
                <form method="POST" action="{{ route('usulan-pembangunan.status', $usulan) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm" required>
                            @foreach ($statusList as $value => $label)
                                <option value="{{ $value }}" @selected($usulan->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Catatan</label>
                        <textarea name="catatan_bpd" class="form-control form-control-sm" rows="3" maxlength="2000">{{ old('catatan_bpd', $usulan->catatan_bpd) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Simpan</button>
                </form>
            @else
                <p class="text-muted small mb-0">Pemerintah Desa hanya dapat melihat usulan ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
