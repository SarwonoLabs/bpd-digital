@extends('layouts.app')

@section('title', 'Usulan Pembangunan')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Usulan Prioritas Pembangunan</h1>
    <p class="text-muted small mb-0">Usulan yang diajukan warga lewat formulir partisipasi publik.</p>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-4 col-lg-3">
        <select name="kategori" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Kategori</option>
            @foreach ($kategoriList as $kategori)
                <option value="{{ $kategori }}" @selected($filterKategori === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-4 col-lg-3">
        <select name="status" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Status</option>
            @foreach ($statusList as $value => $label)
                <option value="{{ $value }}" @selected($filterStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="stat-card">
    @forelse ($usulan as $item)
        <a href="{{ route('usulan-pembangunan.show', $item) }}" class="d-block border rounded-3 p-3 mb-2 text-decoration-none text-body">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ $item->kategori }}</span>
                    <div class="fw-semibold small">{{ $item->judul }}</div>
                    <div class="text-muted small">
                        Dusun {{ $item->dusun }} &middot; {{ $item->created_at->translatedFormat('d M Y') }}
                    </div>
                </div>
                <span class="status-badge status-{{ $item->status }} flex-shrink-0">{{ $item->labelStatus() }}</span>
            </div>
        </a>
    @empty
        <p class="text-muted small mb-0">Belum ada usulan pembangunan yang diajukan warga.</p>
    @endforelse
</div>

<div class="mt-3">{{ $usulan->links() }}</div>
@endsection
