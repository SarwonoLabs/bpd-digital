@extends('layouts.app')

@section('title', 'Monitoring APBDes & Kinerja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Monitoring APB Desa & Laporan Kinerja</h1>
        <p class="text-muted small mb-0">Arsip dokumen, program &amp; realisasi anggaran, serta catatan evaluasi BPD.</p>
    </div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label class="small text-muted mb-0">Tahun</label>
        <select name="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
            @foreach ($tahunTersedia as $t)
                <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="alert alert-warning small d-flex gap-2 mb-4">
    <i class="bi bi-exclamation-triangle flex-shrink-0 mt-1"></i>
    <div>
        Aplikasi ini membantu mengarsipkan dokumen dan menelaah data yang dilaporkan,
        <strong>bukan pengganti audit resmi</strong>. Angka realisasi yang belum diverifikasi
        BPD ditandai jelas dan tidak boleh dianggap pasti.
    </div>
</div>

{{-- ================= Dokumen Arsip ================= --}}
<div class="stat-card mb-4">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-archive me-1"></i>Dokumen Arsip</h2>

    <div class="table-responsive mb-3">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Diunggah Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokumen as $item)
                    <tr>
                        <td class="small fw-semibold">
                            {{ $item->judul }}
                            @if ($item->keterangan)
                                <div class="text-muted fw-normal">{{ $item->keterangan }}</div>
                            @endif
                        </td>
                        <td class="small"><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $item->labelJenis() }}</span></td>
                        <td class="small">{{ $item->diunggahOleh->name ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('anggaran.dokumen.unduh', $item) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></a>
                            @if ($item->bolehDihapusOleh(auth()->user()))
                                <form method="POST" action="{{ route('anggaran.dokumen.hapus', $item) }}" class="d-inline" data-konfirmasi="Hapus dokumen ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3 small">Belum ada dokumen untuk tahun {{ $tahun }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('anggaran.dokumen.simpan') }}" enctype="multipart/form-data" class="row g-2">
        @csrf
        <div class="col-sm-3">
            <select name="jenis" class="form-select form-select-sm" required>
                @foreach ($jenisDokumenList as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-3">
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Judul dokumen" required maxlength="150">
        </div>
        <div class="col-sm-2">
            <input type="number" name="tahun" class="form-control form-control-sm" value="{{ $tahun }}" min="2000" max="{{ now()->year + 1 }}" required>
        </div>
        <div class="col-sm-3">
            <input type="file" name="berkas" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf" required>
        </div>
        <div class="col-sm-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Unggah</button>
        </div>
    </form>
</div>

{{-- ================= Program & Realisasi ================= --}}
<div class="stat-card mb-4" id="program-anggaran">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-bar-chart-line me-1"></i>Program & Realisasi Anggaran</h2>

    {{-- Kartu, bukan tabel — baris program di sini punya terlalu banyak
         informasi (nama, bidang, dua angka Rupiah, status, tiga aksi) untuk
         muat sebagai kolom tabel di layar sempit tanpa terpotong di luar
         jangkauan gulir horizontal yang tidak terlihat jelas oleh pengguna. --}}
    <div class="mb-3">
        @forelse ($program as $item)
            <div class="border rounded-3 p-3 mb-2">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-2">
                    <div>
                        <div class="fw-semibold small">{{ $item->nama_program }}</div>
                        <div class="text-muted small">{{ $item->bidang ?: '—' }}</div>
                    </div>
                    <span class="status-badge status-{{ $item->status_verifikasi }} flex-shrink-0">
                        {{ $item->terverifikasi() ? 'Terverifikasi' : 'Belum Diverifikasi' }}
                    </span>
                </div>

                <div class="row g-2 small mb-2">
                    <div class="col-6">
                        <div class="text-muted">Rencana</div>
                        <div class="fw-semibold">{{ rupiah($item->anggaran_rencana) }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Realisasi</div>
                        <div class="fw-semibold">
                            {{ rupiah($item->anggaran_realisasi) }}
                            @if ($item->persentaseRealisasi() !== null)
                                <span class="text-muted fw-normal">({{ $item->persentaseRealisasi() }}%)</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-1 flex-wrap">
                    @if ($bolehVerifikasi && ! $item->terverifikasi() && $item->anggaran_realisasi !== null)
                        <form method="POST" action="{{ route('anggaran.program.verifikasi', $item) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check-lg me-1"></i>Verifikasi
                            </button>
                        </form>
                    @endif
                    @if ($item->bolehDiubahOleh(auth()->user()))
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalProgram{{ $item->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('anggaran.program.hapus', $item) }}" data-konfirmasi="Hapus program ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($item->bolehDiubahOleh(auth()->user()))
                <div class="modal fade" id="modalProgram{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('anggaran.program.update', $item) }}" class="modal-content">
                            @csrf @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Program</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if ($item->terverifikasi())
                                    <div class="alert alert-warning small">
                                        Program ini sudah terverifikasi. Mengubah angka di bawah akan
                                        mengembalikannya ke status <strong>belum diverifikasi</strong>.
                                    </div>
                                @endif
                                <input type="hidden" name="tahun" value="{{ $item->tahun }}">
                                <div class="mb-2">
                                    <label class="form-label small">Nama Program</label>
                                    <input type="text" name="nama_program" class="form-control form-control-sm" value="{{ $item->nama_program }}" required maxlength="150">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Bidang</label>
                                    <input type="text" name="bidang" class="form-control form-control-sm" value="{{ $item->bidang }}" maxlength="100">
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small">Anggaran Rencana</label>
                                        <input type="number" step="0.01" name="anggaran_rencana" class="form-control form-control-sm" value="{{ $item->anggaran_rencana }}" required min="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">Anggaran Realisasi</label>
                                        <input type="number" step="0.01" name="anggaran_realisasi" class="form-control form-control-sm" value="{{ $item->anggaran_realisasi }}" min="0">
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label small">Catatan Realisasi</label>
                                    <input type="text" name="catatan_realisasi" class="form-control form-control-sm" value="{{ $item->catatan_realisasi }}" maxlength="1000" placeholder="Sumber/konteks laporan">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @empty
            <p class="text-muted small mb-0">Belum ada program untuk tahun {{ $tahun }}.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('anggaran.program.simpan') }}" class="row g-2">
        @csrf
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <div class="col-sm-3">
            <input type="text" name="nama_program" class="form-control form-control-sm" placeholder="Nama program" required maxlength="150">
        </div>
        <div class="col-sm-2">
            <input type="text" name="bidang" class="form-control form-control-sm" placeholder="Bidang (opsional)" maxlength="100">
        </div>
        <div class="col-sm-2">
            <input type="number" step="0.01" name="anggaran_rencana" class="form-control form-control-sm" placeholder="Anggaran rencana" required min="0">
        </div>
        <div class="col-sm-2">
            <input type="number" step="0.01" name="anggaran_realisasi" class="form-control form-control-sm" placeholder="Realisasi (opsional)" min="0">
        </div>
        <div class="col-sm-2">
            <input type="text" name="catatan_realisasi" class="form-control form-control-sm" placeholder="Catatan (opsional)" maxlength="1000">
        </div>
        <div class="col-sm-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Catat</button>
        </div>
    </form>
</div>

{{-- ================= Catatan Evaluasi ================= --}}
<div class="stat-card">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-journal-text me-1"></i>Catatan Evaluasi BPD</h2>

    @forelse ($catatan as $item)
        <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
            <div>
                <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ $item->labelJenis() }}</span>
                <p class="small mb-0">{{ $item->isi }}</p>
                <div class="text-muted small">{{ $item->dicatatOleh->name ?? '—' }} &middot; {{ $item->created_at->translatedFormat('d M Y') }}</div>
            </div>
            @if ($item->bolehDihapusOleh(auth()->user()))
                <form method="POST" action="{{ route('anggaran.catatan.hapus', $item) }}" data-konfirmasi="Hapus catatan ini?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada catatan evaluasi untuk tahun {{ $tahun }}.</p>
    @endforelse

    @if ($bolehCatatEvaluasi)
        <form method="POST" action="{{ route('anggaran.catatan.simpan') }}" class="row g-2 mt-3">
            @csrf
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <div class="col-sm-2">
                <select name="jenis" class="form-select form-select-sm" required>
                    @foreach ($jenisCatatanList as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-8">
                <input type="text" name="isi" class="form-control form-control-sm" placeholder="Tulis catatan..." required maxlength="2000">
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Tambah</button>
            </div>
        </form>
    @endif
</div>
@endsection
