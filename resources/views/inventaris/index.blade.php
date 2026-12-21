@extends('layouts.app')

@section('title', 'Inventaris BPD')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Buku Data Inventaris BPD</h1>
        <p class="text-muted small mb-0">Barang/bangunan inventaris milik BPD sendiri — bukan aset desa (lihat modul APBDes untuk itu).</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('inventaris.cetak') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak
        </a>
        @if ($bolehKelola)
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahInventaris">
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
                    <th>Nama Barang</th>
                    <th>Asal</th>
                    <th>Kondisi Awal</th>
                    <th>Penghapusan</th>
                    <th>Kondisi Akhir</th>
                    <th>Keterangan</th>
                    @if ($bolehKelola)<th class="text-end">Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse ($inventaris as $item)
                    <tr>
                        <td class="fw-semibold small">{{ $item->nama_barang }}</td>
                        <td class="small">{{ $item->labelAsal() }}</td>
                        <td class="small">{{ $item->labelKondisiAwal() }}</td>
                        <td class="small text-muted">
                            @if ($item->cara_penghapusan)
                                {{ $item->labelCaraPenghapusan() }}@if ($item->tanggal_penghapusan) ({{ $item->tanggal_penghapusan->format('d-m-Y') }})@endif
                            @else
                                —
                            @endif
                        </td>
                        <td class="small">{{ $item->kondisi_akhir ? $item->labelKondisiAkhir() : '—' }}</td>
                        <td class="small text-muted">{{ $item->keterangan ?: '—' }}</td>
                        @if ($bolehKelola)
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('inventaris.destroy', $item) }}" class="d-inline" data-konfirmasi="Hapus data inventaris ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>

                    @if ($bolehKelola)
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('inventaris.update', $item) }}" class="modal-content">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Inventaris</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        @include('inventaris._kolom-form', ['item' => $item])
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="{{ $bolehKelola ? 7 : 6 }}" class="text-center text-muted py-4">Belum ada data inventaris.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($bolehKelola)
    <div class="modal fade" id="modalTambahInventaris" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('inventaris.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Inventaris</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('inventaris._kolom-form')
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
