@extends('layouts.app')

@section('title', 'Bidang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Bidang</h1>
        <p class="text-muted small mb-0">Pengelompokan tugas pengawasan & penugasan aspirasi.</p>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBidang">
        <i class="bi bi-plus-lg me-1"></i>Tambah Bidang
    </button>
</div>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Bidang</th>
                    <th>Deskripsi</th>
                    <th>Anggota</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bidang as $item)
                    <tr>
                        <td class="fw-semibold small">{{ $item->nama_bidang }}</td>
                        <td class="small text-muted">{{ $item->deskripsi ?: '—' }}</td>
                        <td class="small">{{ $item->anggota_count }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('bidang.destroy', $item) }}" class="d-inline" data-konfirmasi="Hapus bidang ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('bidang.update', $item) }}" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Bidang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small">Nama Bidang</label>
                                        <input type="text" name="nama_bidang" class="form-control" value="{{ $item->nama_bidang }}" required maxlength="100">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small">Deskripsi</label>
                                        <input type="text" name="deskripsi" class="form-control" value="{{ $item->deskripsi }}" maxlength="255">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada bidang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahBidang" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('bidang.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Bidang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small">Nama Bidang</label>
                    <input type="text" name="nama_bidang" class="form-control" required maxlength="100" placeholder="Contoh: Pembangunan">
                </div>
                <div class="mb-0">
                    <label class="form-label small">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" maxlength="255">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
