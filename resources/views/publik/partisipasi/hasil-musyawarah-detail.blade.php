@extends('layouts.publik')

@section('title', $rapat->judul)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="mb-3">
                <a href="{{ route('publik.partisipasi.hasil-musyawarah') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar hasil musyawarah</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-muted small mb-1">{{ $rapat->tanggal->translatedFormat('d F Y') }}</div>
                    <h1 class="h4 fw-bold mb-3">{{ $rapat->judul }}</h1>

                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-people text-muted"></i>
                        <span class="small text-muted">{{ $totalHadir }} warga hadir pada musyawarah ini</span>
                    </div>

                    <h2 class="h6 fw-bold mb-2">Notulen</h2>
                    @if ($rapat->notulen)
                        <p class="small mb-4" style="white-space: pre-line">{{ $rapat->notulen }}</p>
                    @else
                        <p class="text-muted small mb-4">Notulen belum tersedia.</p>
                    @endif

                    <h2 class="h6 fw-bold mb-2">Keputusan & Kesepakatan</h2>
                    @forelse ($rapat->keputusan as $keputusan)
                        <div class="d-flex gap-2 py-2 border-bottom">
                            <span class="fw-semibold small">{{ $keputusan->urutan }}.</span>
                            <p class="small mb-0">{{ $keputusan->isi }}</p>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada keputusan yang dicatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
