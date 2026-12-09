@extends('layouts.publik')

@section('title', 'Masuk Staf')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <img src="{{ gambar_pengaturan('identitas.logo_bpd', 'assets/images/logo-bpd.png') }}" alt="Logo BPD" class="mb-3" style="height:4.5rem;width:auto;">
                        <h1 class="h4 fw-bold mb-1">Masuk ke BPD Digital</h1>
                        <p class="text-muted small mb-0">Khusus Ketua, Sekretaris, Anggota BPD, dan Pemerintah Desa.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <x-password-input name="password" required />
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
                        </div>

                        <x-recaptcha saklar="keamanan.recaptcha_login" />

                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </form>
                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                <a href="{{ route('beranda') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
            </p>
        </div>
    </div>
</div>
@endsection
