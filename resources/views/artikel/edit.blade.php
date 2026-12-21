@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('artikel.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    @if ($artikel->status === 'terbit')
        <a href="{{ route('publik.artikel.show', $artikel) }}" target="_blank" class="small"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di halaman publik</a>
    @endif
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Edit Artikel</h1>

            <form method="POST" action="{{ route('artikel.update', $artikel) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('artikel._form', ['artikel' => $artikel])
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
