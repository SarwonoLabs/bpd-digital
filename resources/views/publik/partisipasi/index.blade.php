@extends('layouts.publik')

@section('title', 'Partisipasi Masyarakat')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-lg-9 text-center">
            <h1 class="h3 fw-bold mb-2">Partisipasi Masyarakat</h1>
            <p class="text-muted mb-0">
                Sampaikan kebutuhan dan usulan Anda sebelum keputusan penting dibahas BPD —
                suara warga ikut menentukan arah pembangunan desa.
            </p>
        </div>
    </div>

    <div class="row g-3 justify-content-center mb-5">
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('publik.partisipasi.usulan') }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                <div class="card-body text-center p-4">
                    <i class="bi bi-signpost-split fs-2 text-primary mb-2 d-block"></i>
                    <div class="fw-semibold small">Usulan Pembangunan</div>
                    <div class="text-muted small mt-1">{{ $totalUsulan }} usulan masuk</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('publik.partisipasi.survei') }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                <div class="card-body text-center p-4">
                    <i class="bi bi-clipboard-data fs-2 text-primary mb-2 d-block"></i>
                    <div class="fw-semibold small">Isi Survei</div>
                    <div class="text-muted small mt-1">{{ $surveiAktif->count() }} survei aktif</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('publik.partisipasi.musdes') }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                <div class="card-body text-center p-4">
                    <i class="bi bi-calendar-event fs-2 text-primary mb-2 d-block"></i>
                    <div class="fw-semibold small">Daftar Musdes</div>
                    <div class="text-muted small mt-1">{{ $musdesMendatang->count() }} Musdes mendatang</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('publik.partisipasi.hasil-musyawarah') }}" class="card border-0 shadow-sm h-100 text-decoration-none text-body">
                <div class="card-body text-center p-4">
                    <i class="bi bi-megaphone fs-2 text-primary mb-2 d-block"></i>
                    <div class="fw-semibold small">Hasil Musyawarah</div>
                    <div class="text-muted small mt-1">{{ $hasilTerbaru->count() }} hasil terbaru</div>
                </div>
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 text-center">
            <a href="{{ route('publik.partisipasi.rekap-usulan') }}" class="small">
                <i class="bi bi-bar-chart me-1"></i>Lihat rekap usulan per kategori & dusun
            </a>
        </div>
    </div>
</div>
@endsection
