@extends('layouts.publik')

@section('title', 'Artikel & Pengumuman')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-lg-9 text-center">
            <h1 class="h3 fw-bold mb-2">Artikel &amp; Pengumuman</h1>
            <p class="text-muted mb-0">Informasi, kegiatan, dan pengumuman dari BPD Desa {{ setting('identitas.nama_desa') }} untuk warga.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($artikel as $item)
            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('publik.artikel.show', $item) }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                    @if ($item->gambarSampulUrl())
                        <img src="{{ $item->gambarSampulUrl() }}" alt="{{ $item->judul }}" class="card-img-top" style="height:10rem;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:10rem;">
                            <i class="bi bi-newspaper fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <div class="text-muted small mb-1">{{ $item->tanggal_terbit?->translatedFormat('d F Y') }}</div>
                        <h2 class="h6 fw-bold mb-1">{{ $item->judul }}</h2>
                        @if ($item->ringkasan)
                            <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($item->ringkasan, 100) }}</p>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center text-muted">
                        Belum ada artikel yang dipublikasikan.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $artikel->links() }}</div>
</div>
@endsection
