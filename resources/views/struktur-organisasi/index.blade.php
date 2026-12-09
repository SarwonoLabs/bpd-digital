@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Struktur Organisasi BPD</h1>
        <p class="text-muted small mb-0">Bagan yang tampil di halaman publik. Jabatan dan bidang akun login diatur di menu Akun Pengguna.</p>
    </div>
    @if (auth()->user()->isPengurusInti())
        <a href="{{ route('bidang.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-grid me-1"></i>Kelola Bidang
        </a>
    @endif
</div>

@if (auth()->user()->isPengurusInti())
    @include('struktur-organisasi._bagan-admin')
@else
    <div class="stat-card"><x-bagan-struktur :baris="$bagan" :periode="$periode" /></div>
@endif
@endsection
