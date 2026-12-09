@extends('layouts.app')

@section('title', 'Edit Kegiatan Pembangunan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengawasan.show', $kegiatan) }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Edit Kegiatan Pembangunan</h1>

            <form method="POST" action="{{ route('pengawasan.update', $kegiatan) }}">
                @csrf
                @method('PUT')
                @include('pengawasan._form', ['kegiatan' => $kegiatan])
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
