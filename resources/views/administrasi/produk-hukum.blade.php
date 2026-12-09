@extends('layouts.app')

@section('title', $produkHukum->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('administrasi.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke register</a>
</div>

<div class="stat-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <div>
            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $produkHukum->labelJenis() }}</span>
            <h1 class="h5 fw-bold mb-0">
                @if ($produkHukum->nomor)
                    {{ $produkHukum->nomor }} —
                @endif
                {{ $produkHukum->judul }}
            </h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="status-badge status-{{ $produkHukum->status }}">{{ $produkHukum->labelStatus() }}</span>
            <a href="{{ route('administrasi.produk-hukum.cetak', $produkHukum) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Cetak
            </a>
            @if ($produkHukum->berkas_path)
                <a href="{{ route('administrasi.produk-hukum.berkas', $produkHukum) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></a>
            @endif
            @if ($bolehKelola)
                <form method="POST" action="{{ route('administrasi.produk-hukum.hapus', $produkHukum) }}" data-konfirmasi="Hapus produk hukum ini?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            @endif
        </div>
    </div>

    <dl class="row small mb-0 mt-3">
        <dt class="col-sm-3 text-muted fw-normal">Tahun</dt>
        <dd class="col-sm-9">{{ $produkHukum->tahun }}</dd>
        @if ($produkHukum->tanggal_penetapan)
            <dt class="col-sm-3 text-muted fw-normal">Tanggal Penetapan</dt>
            <dd class="col-sm-9">{{ $produkHukum->tanggal_penetapan->translatedFormat('d F Y') }}</dd>
        @endif
        @if ($produkHukum->masa_berlaku_sampai)
            <dt class="col-sm-3 text-muted fw-normal">Berlaku Sampai</dt>
            <dd class="col-sm-9 {{ $produkHukum->sudahKedaluwarsa() ? 'text-danger fw-semibold' : '' }}">
                {{ $produkHukum->masa_berlaku_sampai->translatedFormat('d F Y') }}
                @if ($produkHukum->sudahKedaluwarsa())
                    <span class="small">(sudah lewat, perlu ditinjau ulang)</span>
                @endif
            </dd>
        @endif
        @if ($produkHukum->keterangan)
            <dt class="col-sm-3 text-muted fw-normal">Keterangan</dt>
            <dd class="col-sm-9">{{ $produkHukum->keterangan }}</dd>
        @endif
        <dt class="col-sm-3 text-muted fw-normal">Dicatat Oleh</dt>
        <dd class="col-sm-9">{{ $produkHukum->dicatatOleh->name ?? '—' }}</dd>
    </dl>

    @if ($produkHukum->isi_ringkas)
        <hr>
        <p class="small mb-0" style="white-space: pre-line">{{ $produkHukum->isi_ringkas }}</p>
    @endif

    @if ($bolehKelola)
        <hr>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#ubahProdukHukum"><i class="bi bi-pencil me-1"></i>Ubah Data</button>
        <div class="collapse {{ $errors->any() ? 'show' : '' }} mt-3" id="ubahProdukHukum">
            <form method="POST" action="{{ route('administrasi.produk-hukum.update', $produkHukum) }}" enctype="multipart/form-data" class="row g-2">
                @csrf @method('PUT')
                <div class="col-sm-4">
                    <label class="form-label small mb-0">Jenis</label>
                    <select name="jenis" class="form-select form-select-sm" required>
                        @foreach (\App\Models\ProdukHukum::JENIS as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('jenis', $produkHukum->jenis) === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4">
                    <label class="form-label small mb-0">Nomor</label>
                    <input type="text" name="nomor" class="form-control form-control-sm" maxlength="100" value="{{ old('nomor', $produkHukum->nomor) }}">
                </div>
                <div class="col-sm-2">
                    <label class="form-label small mb-0">Tahun</label>
                    <input type="number" name="tahun" class="form-control form-control-sm" min="2000" max="{{ now()->year + 1 }}" required value="{{ old('tahun', $produkHukum->tahun) }}">
                </div>
                <div class="col-sm-2">
                    <label class="form-label small mb-0">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        @foreach (\App\Models\ProdukHukum::STATUS as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('status', $produkHukum->status) === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small mb-0">Judul / Tentang</label>
                    <input type="text" name="judul" class="form-control form-control-sm" maxlength="255" required value="{{ old('judul', $produkHukum->judul) }}">
                </div>
                <div class="col-sm-3">
                    <label class="form-label small mb-0">Tanggal penetapan</label>
                    <input type="date" name="tanggal_penetapan" class="form-control form-control-sm" value="{{ old('tanggal_penetapan', $produkHukum->tanggal_penetapan?->format('Y-m-d')) }}">
                </div>
                <div class="col-sm-3">
                    <label class="form-label small mb-0">Berlaku s.d.</label>
                    <input type="date" name="masa_berlaku_sampai" class="form-control form-control-sm" value="{{ old('masa_berlaku_sampai', $produkHukum->masa_berlaku_sampai?->format('Y-m-d')) }}">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small mb-0">Ganti berkas <span class="text-muted">(opsional)</span></label>
                    <input type="file" name="berkas" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf">
                </div>
                <div class="col-12">
                    <label class="form-label small mb-0">Uraian singkat</label>
                    <textarea name="isi_ringkas" class="form-control form-control-sm" rows="3" maxlength="5000">{{ old('isi_ringkas', $produkHukum->isi_ringkas) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small mb-0">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255" value="{{ old('keterangan', $produkHukum->keterangan) }}">
                </div>
                @if ($errors->any())<div class="col-12 text-danger small">{{ $errors->first() }}</div>@endif
                <div class="col-12"><button class="btn btn-sm btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    @endif
</div>

@if (in_array($produkHukum->jenis, ['rancangan_perdes'], true) || $produkHukum->pembahasan->isNotEmpty())
    <div class="stat-card">
        <h2 class="h6 fw-bold mb-3">Catatan Pembahasan</h2>

        <div class="timeline">
            @forelse ($produkHukum->pembahasan as $catatan)
                <div class="timeline-item">
                    <div class="d-flex justify-content-between flex-wrap gap-1">
                        <span class="fw-semibold small">{{ $catatan->dicatatOleh->name ?? 'Sistem' }}</span>
                        <span class="text-muted small">{{ $catatan->created_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                    <p class="small mb-0 mt-1">{{ $catatan->isi }}</p>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada catatan pembahasan.</p>
            @endforelse
        </div>

        @if ($bolehKelola)
            <form method="POST" action="{{ route('administrasi.produk-hukum.pembahasan', $produkHukum) }}" class="d-flex gap-2 mt-3">
                @csrf
                <input type="text" name="isi" class="form-control form-control-sm" placeholder="Tulis catatan pembahasan..." required maxlength="2000">
                <button type="submit" class="btn btn-sm btn-outline-primary flex-shrink-0">Tambah</button>
            </form>
        @endif
    </div>
@endif
@endsection
