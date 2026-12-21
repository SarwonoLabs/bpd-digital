@extends('layouts.app')

@section('title', 'Keuangan BPD')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Buku Laporan Keuangan BPD</h1>
        <p class="text-muted small mb-0">Catatan kas operasional BPD sendiri (tunjangan, ATK, konsumsi rapat) — bukan monitoring APBDes desa.</p>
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
        <a href="{{ route('keuangan-bpd.cetak', ['tahun' => $tahun]) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak
        </a>
        @if ($bolehKelola)
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKeuangan">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </button>
        @endif
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6">
        <div class="stat-card"><div class="small text-muted mb-1">Total Penerimaan {{ $tahun }}</div><div class="h5 fw-bold mb-0 text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div></div>
    </div>
    <div class="col-sm-6">
        <div class="stat-card"><div class="small text-muted mb-1">Total Pengeluaran {{ $tahun }}</div><div class="h5 fw-bold mb-0 text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div></div>
    </div>
</div>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Uraian</th>
                    <th>Jenis</th>
                    <th class="text-end">Jumlah</th>
                    @if ($bolehKelola)<th class="text-end">Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse ($catatan as $item)
                    <tr>
                        <td class="small">{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td class="small">{{ $item->uraian }}</td>
                        <td class="small"><span class="badge {{ $item->jenis === 'masuk' ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }}">{{ $item->labelJenis() }}</span></td>
                        <td class="small text-end">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        @if ($bolehKelola)
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('keuangan-bpd.destroy', $item) }}" class="d-inline" data-konfirmasi="Hapus catatan keuangan ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>

                    @if ($bolehKelola)
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('keuangan-bpd.update', $item) }}" class="modal-content">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Catatan Keuangan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        @include('keuangan-bpd._kolom-form', ['item' => $item])
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="{{ $bolehKelola ? 5 : 4 }}" class="text-center text-muted py-4">Belum ada catatan keuangan pada tahun {{ $tahun }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($bolehKelola)
    <div class="modal fade" id="modalTambahKeuangan" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('keuangan-bpd.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Catatan Keuangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('keuangan-bpd._kolom-form')
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
