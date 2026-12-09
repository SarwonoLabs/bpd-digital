@extends('layouts.app')

@section('title', 'Edit Rapat')

@section('content')
<div class="mb-3">
    <a href="{{ route('rapat.show', $rapat) }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Edit Rapat</h1>

            <form method="POST" action="{{ route('rapat.update', $rapat) }}">
                @csrf
                @method('PUT')
                @include('rapat._form', ['rapat' => $rapat])
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
