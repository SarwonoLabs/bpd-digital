@extends('layouts.app')

@section('title', 'Daftar Aspirasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Aspirasi & Pengaduan</h1>
        <p class="text-muted small mb-0">
            @if (auth()->user()->isPengurusInti())
                Seluruh aspirasi yang masuk dari warga.
            @else
                Aspirasi yang ditugaskan kepada Anda.
            @endif
        </p>
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-4 col-lg-3">
        <select name="status" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Status</option>
            <option value="berjalan" @selected($filterStatus === 'berjalan')>Sedang Berjalan (belum selesai)</option>
            @foreach ($statusList as $status)
                <option value="{{ $status }}" @selected($filterStatus === $status)>{{ status_aspirasi_label($status) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-4 col-lg-3">
        <select name="kategori_id" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Kategori</option>
            @foreach ($kategoriList as $kategori)
                <option value="{{ $kategori->id }}" @selected($filterKategori == $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tiket</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penanggung Jawab</th>
                    <th>Status</th>
                    <th>Diajukan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aspirasi as $item)
                    <tr class="cursor-pointer" data-tautan="{{ route('aspirasi.show', $item) }}" style="cursor:pointer">
                        <td class="fw-semibold small">{{ $item->nomor_tiket }}</td>
                        <td class="small">{{ $item->judul }}</td>
                        <td class="small">{{ $item->kategori->nama }}</td>
                        <td class="small">{{ $item->ditugaskanKe->name ?? '—' }}</td>
                        <td><span class="status-badge status-{{ $item->status }}">{{ $item->labelStatus() }}</span></td>
                        <td class="small text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aspirasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $aspirasi->links() }}</div>
@endsection
