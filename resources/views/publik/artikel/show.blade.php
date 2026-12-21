@extends('layouts.publik')

@section('title', $artikel->judul)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="mb-3">
                <a href="{{ route('publik.artikel.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar artikel</a>
            </div>

            <div class="card border-0 shadow-sm">
                @if ($artikel->gambarSampulUrl())
                    <img src="{{ $artikel->gambarSampulUrl() }}" alt="{{ $artikel->judul }}" class="card-img-top" style="max-height:24rem;object-fit:cover;">
                @endif
                <div class="card-body p-4 p-md-5">
                    <div class="text-muted small mb-1">{{ $artikel->tanggal_terbit?->translatedFormat('d F Y') }}</div>
                    <h1 class="h4 fw-bold mb-4">{{ $artikel->judul }}</h1>

                    <div class="artikel-isi">
                        {!! $artikel->isiHtml() !!}
                    </div>
                </div>
            </div>

            @if ($lainnya->isNotEmpty())
                <div class="mt-5">
                    <h2 class="h6 fw-bold mb-3">Artikel Lainnya</h2>
                    <div class="row g-3">
                        @foreach ($lainnya as $item)
                            <div class="col-12 col-md-4">
                                <a href="{{ route('publik.artikel.show', $item) }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                                    <div class="card-body p-3">
                                        <div class="text-muted small mb-1">{{ $item->tanggal_terbit?->translatedFormat('d M Y') }}</div>
                                        <div class="small fw-semibold">{{ $item->judul }}</div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
