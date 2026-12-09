@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengguna.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Edit Akun — {{ $pengguna->name }}</h1>

            <form method="POST" action="{{ route('pengguna.update', $pengguna) }}">
                @csrf
                @method('PUT')
                @include('pengguna._form', ['pengguna' => $pengguna])
                <button type="submit" class="btn btn-primary btn-sm mt-2">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
