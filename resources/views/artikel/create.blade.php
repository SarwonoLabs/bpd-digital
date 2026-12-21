@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="mb-3">
    <a href="{{ route('artikel.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Tambah Artikel Baru</h1>

            <form method="POST" action="{{ route('artikel.store') }}" enctype="multipart/form-data">
                @csrf
                @include('artikel._form', ['artikel' => null])
                <button type="submit" class="btn btn-primary btn-sm">Simpan Artikel</button>
            </form>
        </div>
    </div>
</div>
@endsection
