@extends('layouts.app')

@section('title', 'Catat Kegiatan Pembangunan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengawasan.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Catat Kegiatan Pembangunan</h1>

            <form method="POST" action="{{ route('pengawasan.store') }}">
                @csrf
                @include('pengawasan._form', ['kegiatan' => null])
                <button type="submit" class="btn btn-primary btn-sm">Simpan & Lanjutkan</button>
            </form>
        </div>
    </div>
</div>
@endsection
