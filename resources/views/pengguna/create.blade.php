@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengguna.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-4">Tambah Akun Pengguna</h1>

            <form method="POST" action="{{ route('pengguna.store') }}">
                @csrf
                @include('pengguna._form', ['pengguna' => null])
                <button type="submit" class="btn btn-primary btn-sm mt-2">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
