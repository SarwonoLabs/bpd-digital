@extends('layouts.app')

@section('title', 'Buku Tamu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Buku Tamu BPD</h1>
        <p class="text-muted small mb-0">Catatan kunjungan tamu ke Sekretariat BPD.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-muted mb-0" for="tahun">Tahun</label>
            <select name="tahun" id="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                @foreach ($tahunTersedia as $t)
                    <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('buku-tamu.cetak', ['tahun' => $tahun]) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak
        </a>
        @if ($bolehKelola)
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTamu">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </button>
        @endif
    </div>
</div>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Alamat</th>
                    <th>Keperluan</th>
                    @if ($bolehKelola)<th class="text-end">Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse ($tamu as $item)
                    <tr>
                        <td class="small">{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td class="small fw-semibold">{{ $item->nama }}</td>
                        <td class="small text-muted">{{ $item->jabatan ?: '—' }}</td>
                        <td class="small text-muted">{{ $item->alamat ?: '—' }}</td>
                        <td class="small">{{ $item->keperluan }}</td>
                        @if ($bolehKelola)
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('buku-tamu.destroy', $item) }}" class="d-inline" data-konfirmasi="Hapus data tamu ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>

                    @if ($bolehKelola)
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('buku-tamu.update', $item) }}" class="modal-content">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Tamu</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        @include('buku-tamu._kolom-form', ['item' => $item])
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="{{ $bolehKelola ? 6 : 5 }}" class="text-center text-muted py-4">Belum ada tamu tercatat pada tahun {{ $tahun }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($bolehKelola)
    <div class="modal fade" id="modalTambahTamu" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('buku-tamu.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Tamu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('buku-tamu._kolom-form')
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
