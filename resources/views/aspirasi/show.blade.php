@extends('layouts.app')

@section('title', $aspirasi->nomor_tiket)

@section('content')
<div class="mb-3">
    <a href="{{ route('aspirasi.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="text-muted small text-uppercase">{{ $aspirasi->nomor_tiket }}</div>
                    <h1 class="h5 fw-bold mb-0">{{ $aspirasi->judul }}</h1>
                </div>
                <span class="status-badge status-{{ $aspirasi->status }}">{{ $aspirasi->labelStatus() }}</span>
            </div>

            <dl class="row small mb-3">
                <dt class="col-sm-3 text-muted fw-normal">Kategori</dt>
                <dd class="col-sm-9">{{ $aspirasi->kategori->nama }}</dd>
                <dt class="col-sm-3 text-muted fw-normal">Lokasi</dt>
                <dd class="col-sm-9">{{ $aspirasi->lokasi }}</dd>
                <dt class="col-sm-3 text-muted fw-normal">Pelapor</dt>
                <dd class="col-sm-9">
                    {{ $aspirasi->namaTampil(auth()->user()) }}
                    @if ($aspirasi->kontakTampil(auth()->user()))
                        &middot; {{ $aspirasi->kontakTampil(auth()->user()) }}
                    @endif
                    @if ($aspirasi->is_anonim)
                        <span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">Identitas dirahasiakan</span>
                    @endif
                </dd>
                <dt class="col-sm-3 text-muted fw-normal">Bidang</dt>
                <dd class="col-sm-9">{{ $aspirasi->bidang->nama_bidang ?? 'Belum ditentukan' }}</dd>
                <dt class="col-sm-3 text-muted fw-normal">Penanggung Jawab</dt>
                <dd class="col-sm-9">{{ $aspirasi->ditugaskanKe->name ?? 'Belum ditugaskan' }}</dd>
            </dl>

            <p class="mb-3">{{ $aspirasi->deskripsi }}</p>

            @if ($aspirasi->foto_path)
                <img src="{{ route('aspirasi.foto', $aspirasi) }}" alt="Foto aspirasi" class="img-fluid rounded-3" style="max-height: 360px; object-fit: cover;">
            @endif
        </div>

        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Riwayat Tindak Lanjut</h2>
            <div class="timeline">
                @foreach ($aspirasi->riwayat as $baris)
                    <div class="timeline-item">
                        <div class="d-flex justify-content-between flex-wrap gap-1">
                            <span class="fw-semibold small">{{ $baris->labelStatus() }}</span>
                            <span class="text-muted small">{{ $baris->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <div class="small text-muted">{{ $baris->user->name ?? 'Sistem (formulir publik)' }}</div>
                        @if ($baris->catatan)
                            <p class="small mb-1 mt-1">{{ $baris->catatan }}</p>
                        @endif
                        @if ($baris->lampiran_path)
                            <a href="{{ route('aspirasi.riwayat.lampiran', [$aspirasi, $baris->id]) }}" class="small">
                                <i class="bi bi-paperclip me-1"></i>Lihat lampiran
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Perbarui Status</h2>
            <form method="POST" action="{{ route('aspirasi.status', $aspirasi) }}" enctype="multipart/form-data">
                @csrf

                @if ($bolehTugaskan)
                    <div class="mb-3">
                        <label class="form-label small">Bidang</label>
                        <select name="bidang_id" class="form-select form-select-sm">
                            <option value="">— Belum ditentukan —</option>
                            @foreach ($bidangList as $bidang)
                                <option value="{{ $bidang->id }}" @selected($aspirasi->bidang_id === $bidang->id)>{{ $bidang->nama_bidang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small">Tugaskan ke</label>
                        <select name="ditugaskan_ke" class="form-select form-select-sm">
                            <option value="">— Belum ditugaskan —</option>
                            @foreach ($petugasList as $petugas)
                                <option value="{{ $petugas->id }}" @selected($aspirasi->ditugaskan_ke === $petugas->id)>{{ $petugas->name }} ({{ $petugas->labelRole() }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label small">Status Baru</label>
                    <select name="status" class="form-select form-select-sm" required>
                        @foreach ($statusList as $status)
                            <option value="{{ $status }}" @selected($aspirasi->status === $status)>{{ status_aspirasi_label($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Catatan</label>
                    <textarea name="catatan" class="form-control form-control-sm" rows="3" maxlength="2000" placeholder="Jelaskan tindak lanjut yang dilakukan..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Lampiran <span class="text-muted">(opsional)</span></label>
                    <input type="file" name="lampiran" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf">
                    <div class="form-text">JPG, PNG, WEBP, atau PDF. Maksimal 5 MB.</div>
                </div>

                @error('status')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
