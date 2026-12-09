@extends('layouts.app')

@section('title', $survei->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('survei.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="stat-card mb-4">
    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-2">
        <div>
            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $survei->labelJenis() }}</span>
            <h1 class="h5 fw-bold mb-0">{{ $survei->judul }}</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $survei->status === 'aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                {{ $survei->status === 'aktif' ? 'Aktif' : 'Ditutup' }}
            </span>
            @if ($survei->status === 'aktif')
                <form method="POST" action="{{ route('survei.tutup', $survei) }}" data-konfirmasi="Tutup survei ini? Warga tidak dapat mengisi lagi setelah ditutup.">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Tutup Survei</button>
                </form>
            @endif
        </div>
    </div>
    @if ($survei->deskripsi)
        <p class="small text-muted mb-0">{{ $survei->deskripsi }}</p>
    @endif
    <p class="small text-muted mb-0 mt-1">{{ $survei->responden->count() }} warga telah mengisi survei ini.</p>
</div>

<div class="stat-card mb-4">
    <h2 class="h6 fw-bold mb-3">Rekap per Pertanyaan</h2>

    @foreach ($survei->pertanyaan as $pertanyaan)
        <div class="border rounded-3 p-3 mb-3">
            <div class="fw-semibold small mb-2">{{ $pertanyaan->pertanyaan }}</div>

            @if ($pertanyaan->tipe === 'rating')
                @php
                    $nilaiRating = $pertanyaan->jawaban->pluck('isi')->map(fn ($v) => (int) $v);
                @endphp
                @if ($nilaiRating->isEmpty())
                    <p class="text-muted small mb-0">Belum ada jawaban.</p>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 fw-bold text-primary">{{ round($nilaiRating->avg(), 1) }}</span>
                        <span class="small text-muted">rata-rata dari {{ $nilaiRating->count() }} jawaban (skala 1–5)</span>
                    </div>
                @endif
            @else
                @if ($pertanyaan->jawaban->isEmpty())
                    <p class="text-muted small mb-0">Belum ada jawaban.</p>
                @else
                    <ul class="list-unstyled small mb-0" style="max-height: 220px; overflow-y: auto;">
                        @foreach ($pertanyaan->jawaban as $jawaban)
                            <li class="border-bottom py-1">{{ $jawaban->isi }}</li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>
    @endforeach
</div>

<div class="stat-card">
    <h2 class="h6 fw-bold mb-3">Responden</h2>
    @forelse ($survei->responden as $responden)
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div>
                <div class="small fw-semibold">{{ $responden->namaTampil() }}</div>
                <div class="small text-muted">{{ $responden->dusun ?: '—' }}</div>
            </div>
            <div class="small text-muted">{{ $responden->created_at->translatedFormat('d M Y H:i') }}</div>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada responden.</p>
    @endforelse
</div>
@endsection
