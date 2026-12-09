@extends('layouts.app')

@section('title', 'Survei')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Survei Kebutuhan & Kepuasan Warga</h1>
        <p class="text-muted small mb-0">Survei yang dibuka untuk diisi warga lewat halaman partisipasi publik.</p>
    </div>
    <a href="{{ route('survei.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Buat Survei
    </a>
</div>

<div class="stat-card">
    @forelse ($survei as $item)
        <a href="{{ route('survei.hasil', $item) }}" class="d-block border rounded-3 p-3 mb-2 text-decoration-none text-body">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ $item->labelJenis() }}</span>
                    <div class="fw-semibold small">{{ $item->judul }}</div>
                    <div class="text-muted small">{{ $item->responden_count }} responden &middot; dibuat {{ $item->created_at->translatedFormat('d M Y') }}</div>
                </div>
                <span class="badge {{ $item->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis' }} flex-shrink-0">
                    {{ $item->status === 'aktif' ? 'Aktif' : 'Ditutup' }}
                </span>
            </div>
        </a>
    @empty
        <p class="text-muted small mb-0">Belum ada survei yang dibuat.</p>
    @endforelse
</div>

<div class="mt-3">{{ $survei->links() }}</div>
@endsection
