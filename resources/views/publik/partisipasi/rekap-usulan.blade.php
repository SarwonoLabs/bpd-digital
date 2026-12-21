@extends('layouts.publik')

@section('title', 'Rekap Usulan Pembangunan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="mb-4">
                <a href="{{ route('publik.partisipasi.usulan') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke usulan pembangunan</a>
            </div>

            <h1 class="h4 fw-bold mb-1">Rekap Usulan Pembangunan</h1>
            <p class="text-muted small mb-4">
                Ringkasan jumlah usulan warga — tanpa nama pengusul, demi menjaga privasi.
            </p>

            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h2 class="h6 fw-bold mb-3">Per Kategori</h2>
                            @forelse ($perKategori as $baris)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="small">{{ $baris->kategori }}</span>
                                    <span class="badge bg-primary-subtle text-primary">{{ $baris->jumlah }}</span>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h2 class="h6 fw-bold mb-3">Per Dusun</h2>
                            @forelse ($perDusun as $baris)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="small">{{ $baris->dusun }}</span>
                                    <span class="badge bg-primary-subtle text-primary">{{ $baris->jumlah }}</span>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="h6 fw-bold mb-3">Per Status Penanganan</h2>
                            <div class="row g-3 text-center">
                                @foreach (\App\Models\UsulanPembangunan::LABEL as $value => $label)
                                    <div class="col-6 col-sm-3">
                                        <div class="fs-4 fw-bold text-primary">{{ $perStatus[$value] ?? 0 }}</div>
                                        <div class="small text-muted">{{ $label }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
