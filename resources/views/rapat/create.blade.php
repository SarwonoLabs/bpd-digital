@extends('layouts.app')

@section('title', 'Buat Rapat')

@section('content')
<div class="mb-3">
    <a href="{{ route('rapat.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Buat Rapat Baru</h1>

            <form method="POST" action="{{ route('rapat.store') }}">
                @csrf
                @include('rapat._form', ['rapat' => null])
                <button type="submit" class="btn btn-primary btn-sm">Simpan & Lanjutkan</button>
            </form>
        </div>
    </div>
</div>
@endsection
