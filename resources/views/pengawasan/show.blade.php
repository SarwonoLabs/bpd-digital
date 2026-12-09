@extends('layouts.app')

@section('title', $kegiatan->nama)

@section('content')
<div class="mb-3">
    <a href="{{ route('pengawasan.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="stat-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <div>
            <h1 class="h5 fw-bold mb-0">{{ $kegiatan->nama }}</h1>
            <p class="text-muted small mb-0">{{ $kegiatan->lokasi }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $kegiatan->status === 'berjalan' ? 'bg-primary-subtle text-primary' : ($kegiatan->status === 'selesai' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis') }}">
                {{ $kegiatan->labelStatus() }}
            </span>
            @if ($bolehUbahDasar)
                <a href="{{ route('pengawasan.edit', $kegiatan) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
            @endif
        </div>
    </div>

    <p class="small mt-3 mb-3" style="white-space: pre-line">{{ $kegiatan->deskripsi }}</p>

    <dl class="row small mb-0">
        @if ($kegiatan->sumber_dana)
            <dt class="col-sm-2 text-muted fw-normal">Sumber Dana</dt>
            <dd class="col-sm-4">{{ $kegiatan->sumber_dana }}</dd>
        @endif
        <dt class="col-sm-2 text-muted fw-normal">Mulai</dt>
        <dd class="col-sm-4">{{ $kegiatan->tanggal_mulai->translatedFormat('d F Y') }}</dd>
        @if ($kegiatan->tanggal_selesai_rencana)
            <dt class="col-sm-2 text-muted fw-normal">Rencana Selesai</dt>
            <dd class="col-sm-4">{{ $kegiatan->tanggal_selesai_rencana->translatedFormat('d F Y') }}</dd>
        @endif
        <dt class="col-sm-2 text-muted fw-normal">Progres Terakhir</dt>
        <dd class="col-sm-4">{{ $kegiatan->progresTerakhir() !== null ? $kegiatan->progresTerakhir().'%' : 'Belum ada catatan' }}</dd>
    </dl>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <h2 class="h6 fw-bold mb-3">Dokumentasi</h2>

            @foreach ($tahapList as $kunci => $label)
                <h3 class="small fw-semibold text-muted text-uppercase mt-2 mb-2">{{ $label }}</h3>
                @php($fotoTahap = $dokumentasiPerTahap->get($kunci, collect()))
                @if ($fotoTahap->isEmpty())
                    <p class="text-muted small mb-3">Belum ada foto.</p>
                @else
                    <div class="row g-2 mb-3">
                        @foreach ($fotoTahap as $foto)
                            <div class="col-4 col-md-3">
                                <a href="{{ route('pengawasan.dokumentasi.unduh', [$kegiatan, $foto]) }}" target="_blank">
                                    <img src="{{ route('pengawasan.dokumentasi.unduh', [$kegiatan, $foto]) }}" class="img-fluid rounded-2" style="aspect-ratio: 1; object-fit: cover; width: 100%;" alt="{{ $foto->keterangan ?? $label }}">
                                </a>
                                <div class="small text-muted mt-1">{{ $foto->tanggal->translatedFormat('d M Y') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach

            <form method="POST" action="{{ route('pengawasan.dokumentasi.simpan', $kegiatan) }}" enctype="multipart/form-data" class="row g-2 mt-2">
                @csrf
                <div class="col-sm-3">
                    <select name="tahap" class="form-select form-select-sm" required>
                        @foreach ($tahapList as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-sm-4">
                    <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">Unggah</button>
                </div>
                <div class="col-12">
                    <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Keterangan foto (opsional)" maxlength="255">
                </div>
            </form>
        </div>

        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Catatan Progres Fisik</h2>
            @forelse ($kegiatan->progres as $catatan)
                <div class="py-2 border-bottom">
                    <div class="d-flex justify-content-between flex-wrap gap-1">
                        <span class="fw-semibold small">{{ $catatan->persentase }}%</span>
                        <span class="text-muted small">{{ $catatan->tanggal->translatedFormat('d M Y') }} &middot; {{ $catatan->dicatatOleh->name ?? '—' }}</span>
                    </div>
                    <p class="small mb-0 mt-1">{{ $catatan->catatan }}</p>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada catatan progres.</p>
            @endforelse

            <form method="POST" action="{{ route('pengawasan.progres.simpan', $kegiatan) }}" class="row g-2 mt-3">
                @csrf
                <div class="col-sm-3">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-sm-2">
                    <input type="number" name="persentase" class="form-control form-control-sm" min="0" max="100" placeholder="%" required>
                </div>
                <div class="col-sm-5">
                    <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Catatan progres" required maxlength="1000">
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">Catat</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Temuan Lapangan</h2>
            @forelse ($kegiatan->temuan as $temuan)
                <a href="{{ route('pengawasan.temuan', [$kegiatan, $temuan]) }}" class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom text-decoration-none text-body">
                    <p class="small mb-0">{{ \Illuminate\Support\Str::limit($temuan->deskripsi, 70) }}</p>
                    <span class="status-badge status-{{ $temuan->status }} flex-shrink-0">{{ $temuan->labelStatus() }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Belum ada temuan yang dicatat.</p>
            @endforelse

            <form method="POST" action="{{ route('pengawasan.temuan.simpan', $kegiatan) }}" class="mt-3">
                @csrf
                <label class="form-label small">Catat Temuan Baru</label>
                <textarea name="deskripsi" class="form-control form-control-sm mb-2" rows="2" placeholder="Deskripsi temuan" required maxlength="2000"></textarea>
                <textarea name="kendala" class="form-control form-control-sm mb-2" rows="2" placeholder="Kendala (opsional)" maxlength="2000"></textarea>
                <textarea name="rekomendasi" class="form-control form-control-sm mb-2" rows="2" placeholder="Rekomendasi (opsional)" maxlength="2000"></textarea>
                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Simpan Temuan</button>
            </form>
        </div>
    </div>
</div>
@endsection
