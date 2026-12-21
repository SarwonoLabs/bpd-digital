@extends('layouts.app')

@section('title', 'Produk Hukum & Administrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Produk Hukum & Administrasi BPD</h1>
        <p class="text-muted small mb-0">Register Perdes, rancangan Perdes, Keputusan BPD, dan tata tertib.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('administrasi.laporan-kinerja', ['tahun' => $tahun]) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clipboard-data me-1"></i>Laporan Kinerja
        </a>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-journal-text me-1"></i>Buku Administrasi
        </a>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-muted mb-0">Tahun</label>
            <select name="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                @foreach ($tahunTersedia as $t)
                    <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

{{-- ================= Produk Hukum ================= --}}
<div class="stat-card mb-4">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-journal-bookmark me-1"></i>Register Produk Hukum</h2>

    @forelse ($produkHukum as $item)
        <a href="{{ route('administrasi.produk-hukum.show', $item) }}" class="d-block border rounded-3 p-3 mb-2 text-decoration-none text-body">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ $item->labelJenis() }}</span>
                    <div class="fw-semibold small">
                        @if ($item->nomor)
                            {{ $item->nomor }} —
                        @endif
                        {{ $item->judul }}
                    </div>
                    <div class="text-muted small">
                        @if ($item->tanggal_penetapan)
                            Ditetapkan {{ $item->tanggal_penetapan->translatedFormat('d M Y') }}
                        @else
                            Tahun {{ $item->tahun }}
                        @endif
                        @if ($item->masa_berlaku_sampai)
                            &middot; Berlaku s.d. {{ $item->masa_berlaku_sampai->translatedFormat('d M Y') }}
                        @endif
                    </div>
                </div>
                <span class="status-badge status-{{ $item->status }} flex-shrink-0">{{ $item->labelStatus() }}</span>
            </div>
        </a>
    @empty
        <p class="text-muted small mb-0">Belum ada produk hukum untuk tahun {{ $tahun }}.</p>
    @endforelse

    @if ($bolehKelola)
        <form method="POST" action="{{ route('administrasi.produk-hukum.simpan') }}" enctype="multipart/form-data" class="row g-2 mt-3">
            @csrf
            <div class="col-sm-2">
                <select name="jenis" class="form-select form-select-sm" required>
                    @foreach ($jenisProdukHukumList as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2">
                <input type="text" name="nomor" class="form-control form-control-sm" placeholder="Nomor (opsional)" maxlength="100">
            </div>
            <div class="col-sm-3">
                <input type="text" name="judul" class="form-control form-control-sm" placeholder="Judul" required maxlength="255">
            </div>
            <div class="col-sm-1">
                <input type="number" name="tahun" class="form-control form-control-sm" value="{{ $tahun }}" min="2000" max="{{ now()->year + 1 }}" required>
            </div>
            <div class="col-sm-2">
                <select name="status" class="form-select form-select-sm" required>
                    @foreach ($statusProdukHukumList as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Catat</button>
            </div>
            <div class="col-sm-3">
                <label class="form-label small mb-0">Tanggal Penetapan</label>
                <input type="date" name="tanggal_penetapan" class="form-control form-control-sm">
            </div>
            <div class="col-sm-3">
                <label class="form-label small mb-0">Berlaku s.d.</label>
                <input type="date" name="masa_berlaku_sampai" class="form-control form-control-sm">
            </div>
            <div class="col-sm-6">
                <label class="form-label small mb-0">Berkas <span class="text-muted">(opsional)</span></label>
                <input type="file" name="berkas" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf">
            </div>
            <div class="col-sm-8">
                <label class="form-label small mb-0">Uraian singkat <span class="text-muted">(untuk Buku Keputusan)</span></label>
                <input type="text" name="isi_ringkas" class="form-control form-control-sm" maxlength="5000">
            </div>
            <div class="col-sm-4">
                <label class="form-label small mb-0">Keterangan <span class="text-muted">(opsional)</span></label>
                <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255">
            </div>
        </form>
    @endif
</div>

{{-- ================= Surat & buku administrasi ================= --}}
<div class="row g-3">
    <div class="col-md-6">
        <a href="{{ route('surat.index') }}" class="stat-card d-block text-decoration-none text-body h-100">
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-envelope-paper me-1"></i>Arsip Surat Masuk &amp; Keluar</h2>
            <p class="small text-muted mb-0">Catat surat dan lampirkan berkas scan-nya.</p>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('buku.index') }}" class="stat-card d-block text-decoration-none text-body h-100">
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-journal-text me-1"></i>Buku Administrasi BPD</h2>
            <p class="small text-muted mb-0">Data Anggota, Keputusan, Kegiatan, Agenda, dan Ekspedisi siap cetak.</p>
        </a>
    </div>
</div>
@endsection
