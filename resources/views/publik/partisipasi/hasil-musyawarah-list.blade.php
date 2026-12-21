@extends('layouts.publik')

@section('title', 'Hasil Musyawarah')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <h1 class="h4 fw-bold mb-1">Hasil Musyawarah Desa</h1>
            <p class="text-muted small mb-4">Keputusan Musyawarah Desa yang telah dipublikasikan BPD untuk warga.</p>

            @forelse ($daftarHasil as $rapat)
                <a href="{{ route('publik.partisipasi.hasil-musyawarah.show', $rapat) }}" class="card border-0 shadow-sm mb-3 text-decoration-none text-body">
                    <div class="card-body p-4">
                        <div class="text-muted small mb-1">{{ $rapat->tanggal->translatedFormat('d F Y') }}</div>
                        <h2 class="h6 fw-bold mb-1">{{ $rapat->judul }}</h2>
                        <div class="small text-primary">Lihat keputusan &amp; notulen <i class="bi bi-arrow-right"></i></div>
                    </div>
                </a>
            @empty
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center text-muted">
                        Belum ada hasil musyawarah yang dipublikasikan.
                    </div>
                </div>
            @endforelse

            <div class="mt-3">{{ $daftarHasil->links() }}</div>
        </div>
    </div>
</div>
@endsection
