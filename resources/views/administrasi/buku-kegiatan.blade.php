@extends('layouts.app')

@section('title', 'Buku Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Buku Kegiatan</h1>
        <p class="text-muted small mb-0">
            Rekap kronologis rapat, pengawasan pembangunan, surat, dan produk hukum — gabungan baca-saja dari modul lain, bukan pencatatan terpisah.
        </p>
    </div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label class="small text-muted mb-0">Tahun</label>
        <input type="number" name="tahun" class="form-control form-control-sm" style="width:100px" value="{{ $tahun }}" min="2000" max="{{ now()->year + 1 }}" data-kirim-otomatis>
    </form>
</div>

<div class="stat-card p-0">
    <div class="timeline p-4">
        @forelse ($kegiatan as $item)
            <div class="timeline-item">
                <div class="d-flex justify-content-between flex-wrap gap-1">
                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $item['jenis'] }}</span>
                    <span class="text-muted small">{{ $item['tanggal']->translatedFormat('d M Y') }}</span>
                </div>
                @if ($item['tautan'])
                    <a href="{{ $item['tautan'] }}" class="small fw-semibold d-block mt-1">{{ $item['judul'] }}</a>
                @else
                    <p class="small fw-semibold mb-0 mt-1">{{ $item['judul'] }}</p>
                @endif
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada kegiatan tercatat untuk tahun {{ $tahun }}.</p>
        @endforelse
    </div>
</div>
@endsection
