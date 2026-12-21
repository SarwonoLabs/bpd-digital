@extends('layouts.app')

@section('title', 'Artikel & Pengumuman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Artikel &amp; Pengumuman</h1>
        <p class="text-muted small mb-0">Artikel berstatus "Terbit" otomatis tampil di halaman publik untuk warga.</p>
    </div>
    @if ($bolehKelola)
        <a href="{{ route('artikel.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Artikel</a>
    @endif
</div>

@if (session('sukses'))
    <div class="alert alert-success small">{{ session('sukses') }}</div>
@endif

<form method="GET" class="stat-card mb-3 row g-2 align-items-end">
    <div class="col-sm-3">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua</option>
            @foreach ($statusList as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6">
        <label class="form-label small mb-1">Cari judul</label>
        <input type="search" name="q" value="{{ $cari }}" class="form-control form-control-sm" maxlength="100">
    </div>
    <div class="col-sm-3"><button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-search me-1"></i>Cari</button></div>
</form>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal Terbit</th>
                    <th>Penulis</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikel as $item)
                    <tr>
                        <td class="small fw-semibold">{{ $item->judul }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'terbit' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $item->labelStatus() }}</span>
                        </td>
                        <td class="small text-nowrap">{{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="small">{{ $item->dibuatOleh?->name ?? '—' }}</td>
                        <td class="text-end text-nowrap">
                            @if ($item->status === 'terbit')
                                <a href="{{ route('publik.artikel.show', $item) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di halaman publik"><i class="bi bi-box-arrow-up-right"></i></a>
                            @endif
                            @if ($bolehKelola)
                                <a href="{{ route('artikel.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('artikel.destroy', $item) }}" class="d-inline" data-konfirmasi="Hapus artikel ini? Tindakan tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4 small">Belum ada artikel yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $artikel->links() }}</div>
@endsection
