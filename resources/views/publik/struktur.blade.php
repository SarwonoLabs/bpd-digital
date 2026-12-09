@extends('layouts.publik')

@section('title', 'Struktur BPD')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Struktur Organisasi BPD</h1>
            <p class="text-muted small mb-0">Susunan pimpinan dan bidang Badan Permusyawaratan Desa {{ setting('identitas.nama_desa') }}.</p>
        </div>
        @if (setting('struktur.tombol_cetak', '1') === '1')
            <button type="button" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1" data-cetak>
                <i class="bi bi-printer"></i>Cetak
            </button>
        @endif
    </div>

    @if (! $periode->aktif)
        <div class="alert alert-secondary small">
            <i class="bi bi-archive me-1"></i>Ini adalah arsip kepengurusan periode <strong>{{ $periode->nama }}</strong>.
            <a href="{{ route('publik.struktur') }}" class="alert-link">Lihat periode berjalan</a>
        </div>
    @endif

    <x-bagan-struktur :baris="$baris" :periode="$periode" />

    @if ($arsip->isNotEmpty() || ! $periode->aktif)
        <div class="mt-4">
            <h2 class="h6 fw-bold mb-2"><i class="bi bi-clock-history me-1"></i>Periode Kepengurusan</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('publik.struktur') }}" class="btn btn-sm {{ $periode->aktif ? 'btn-primary' : 'btn-outline-primary' }}">Periode berjalan</a>
                @foreach ($arsip as $a)
                    <a href="{{ route('publik.struktur.arsip', $a) }}" class="btn btn-sm {{ $periode->id === $a->id ? 'btn-secondary' : 'btn-outline-secondary' }}">{{ $a->nama }}</a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
