@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Data Diri</h2>
            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $pengguna->name) }}" required maxlength="150">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pengguna->email) }}" required maxlength="150">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Nomor HP</label>
                    <input type="tel" inputmode="tel" data-hanya-telepon pattern="[0-9+\-\s().]*" title="Hanya angka (boleh diawali +, spasi, tanda - atau kurung)" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $pengguna->no_hp) }}" maxlength="20">
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Foto Profil</label>
                    <div class="d-flex align-items-center gap-3">
                        @if ($pengguna->fotoUrl())
                            <img src="{{ $pengguna->fotoUrl() }}" alt="Foto profil" class="rounded-circle" style="width:3.5rem;height:3.5rem;object-fit:cover;">
                        @else
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-semibold" style="width:3.5rem;height:3.5rem;">{{ $pengguna->inisial() }}</span>
                        @endif
                        <input type="file" name="foto" class="form-control form-control-sm @error('foto') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                    </div>
                    @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    @error('berkas')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    <div class="form-text">JPG/PNG/WebP, maks 2 MB. Hanya tampil di aplikasi admin, bukan di halaman publik.</div>
                    @if ($pengguna->foto)
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                            <label class="form-check-label small" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Ganti Kata Sandi</h2>

            @if ($pengguna->wajib_ganti_sandi)
                <div class="alert alert-warning small">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Kata sandi Anda terdeteksi lemah/bawaan. Gantilah sebelum melanjutkan memakai aplikasi.
                </div>
            @endif

            <form method="POST" action="{{ route('profil.sandi') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small">Kata Sandi Saat Ini</label>
                    <x-password-input name="sandi_saat_ini" required />
                </div>

                <div class="mb-3">
                    <label class="form-label small">Kata Sandi Baru</label>
                    <x-password-input name="sandi_baru" required minlength="8" />
                </div>

                <div class="mb-3">
                    <label class="form-label small">Ulangi Kata Sandi Baru</label>
                    <x-password-input name="sandi_baru_confirmation" required minlength="8" />
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Ganti Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
