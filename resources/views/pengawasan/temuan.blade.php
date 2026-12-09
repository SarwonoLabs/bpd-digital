@extends('layouts.app')

@section('title', 'Detail Temuan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengawasan.show', $kegiatan) }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke {{ $kegiatan->nama }}</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <h1 class="h5 fw-bold mb-0">Temuan Lapangan</h1>
                <span class="status-badge status-{{ $temuan->status }}">{{ $temuan->labelStatus() }}</span>
            </div>

            <dl class="small mb-0">
                <dt class="text-muted fw-normal">Deskripsi</dt>
                <dd class="mb-3" style="white-space: pre-line">{{ $temuan->deskripsi }}</dd>

                @if ($temuan->kendala)
                    <dt class="text-muted fw-normal">Kendala</dt>
                    <dd class="mb-3" style="white-space: pre-line">{{ $temuan->kendala }}</dd>
                @endif

                @if ($temuan->rekomendasi)
                    <dt class="text-muted fw-normal">Rekomendasi</dt>
                    <dd class="mb-0" style="white-space: pre-line">{{ $temuan->rekomendasi }}</dd>
                @endif
            </dl>

            <p class="text-muted small mt-3 mb-0">
                Dicatat oleh {{ $temuan->dicatatOleh->name ?? 'Sistem' }} &middot; {{ $temuan->created_at->translatedFormat('d M Y, H:i') }}
            </p>
        </div>

        @if ($statusPilihan !== [])
            <div class="stat-card">
                <h2 class="h6 fw-bold mb-3">
                    {{ auth()->user()->isPemerintahDesa() ? 'Berikan Tanggapan' : 'Perbarui Status' }}
                </h2>

                <form method="POST" action="{{ route('pengawasan.temuan.status', [$kegiatan, $temuan]) }}">
                    @csrf

                    @if (auth()->user()->isPemerintahDesa())
                        <input type="hidden" name="status" value="ditindaklanjuti">
                        <div class="mb-3">
                            <label class="form-label small">Tanggapan Pemerintah Desa</label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="4" required maxlength="2000" placeholder="Jelaskan tanggapan/klarifikasi atas temuan ini..."></textarea>
                        </div>
                    @else
                        <div class="mb-3">
                            <label class="form-label small">Status Baru</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="">Pilih status</option>
                                @foreach ($statusPilihan as $value)
                                    <option value="{{ $value }}">{{ \App\Models\PembangunanTemuan::LABEL[$value] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Catatan</label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="3" maxlength="2000" placeholder="Catatan tambahan (opsional)"></textarea>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </form>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Riwayat Penyelesaian</h2>
            <div class="timeline">
                @foreach ($temuan->riwayat as $baris)
                    <div class="timeline-item">
                        <div class="d-flex justify-content-between flex-wrap gap-1">
                            <span class="fw-semibold small">{{ $baris->labelStatus() }}</span>
                            <span class="text-muted small">{{ $baris->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <div class="small text-muted">{{ $baris->user->name ?? 'Sistem' }}</div>
                        @if ($baris->catatan)
                            <p class="small mb-0 mt-1">{{ $baris->catatan }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
