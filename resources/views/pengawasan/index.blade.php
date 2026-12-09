@extends('layouts.app')

@section('title', 'Pengawasan Pembangunan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Pengawasan Pembangunan Desa</h1>
        <p class="text-muted small mb-0">
            @if (auth()->user()->isPemerintahDesa())
                Kegiatan dengan temuan yang menunggu tanggapan Anda.
            @else
                Seluruh kegiatan pembangunan yang dipantau BPD.
            @endif
        </p>
    </div>
    @unless (auth()->user()->isPemerintahDesa())
        <a href="{{ route('pengawasan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Catat Kegiatan
        </a>
    @endunless
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-4 col-lg-3">
        <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Cari lokasi..." value="{{ $filterLokasi }}">
    </div>
    <div class="col-sm-4 col-lg-3">
        <select name="status" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Status</option>
            @foreach ($statusList as $value => $label)
                <option value="{{ $value }}" @selected($filterStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-2">
        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Cari</button>
    </div>
</form>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Lokasi</th>
                    <th>Mulai</th>
                    <th>Status</th>
                    <th>Temuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatan as $item)
                    <tr class="cursor-pointer" data-tautan="{{ route('pengawasan.show', $item) }}" style="cursor:pointer">
                        <td class="small fw-semibold">{{ $item->nama }}</td>
                        <td class="small">{{ $item->lokasi }}</td>
                        <td class="small">{{ $item->tanggal_mulai->translatedFormat('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'berjalan' ? 'bg-primary-subtle text-primary' : ($item->status === 'selesai' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis') }}">
                                {{ $item->labelStatus() }}
                            </span>
                        </td>
                        <td class="small">{{ $item->temuan_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kegiatan pembangunan yang dicatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $kegiatan->links() }}</div>
@endsection
