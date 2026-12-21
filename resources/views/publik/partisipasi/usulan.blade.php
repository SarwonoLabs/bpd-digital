@extends('layouts.publik')

@section('title', 'Usulan Pembangunan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Ajukan Usulan Prioritas Pembangunan</h1>
                    <p class="text-muted small mb-4">
                        Sampaikan usulan pembangunan untuk dusun atau RT Anda. Tidak perlu akun.
                    </p>

                    <form method="POST" action="{{ route('publik.partisipasi.usulan.simpan') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Usulan</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" maxlength="150" required placeholder="Contoh: Perbaikan jalan menuju Dusun Krajan">
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6 mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <input type="text" class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" value="{{ old('kategori') }}" maxlength="100" required placeholder="Jalan, Irigasi, Air Bersih, dll.">
                                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="dusun" class="form-label">Dusun / RT-RW</label>
                                <input type="text" class="form-control @error('dusun') is-invalid @enderror" id="dusun" name="dusun" value="{{ old('dusun') }}" maxlength="100" required>
                                @error('dusun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Usulan</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" maxlength="3000" required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-sm-6 mb-3">
                                <label for="nama_pengusul" class="form-label">Nama <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('nama_pengusul') is-invalid @enderror" id="nama_pengusul" name="nama_pengusul" value="{{ old('nama_pengusul') }}" maxlength="150">
                                @error('nama_pengusul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label for="kontak_pengusul" class="form-label">Nomor HP <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('kontak_pengusul') is-invalid @enderror" id="kontak_pengusul" name="kontak_pengusul" value="{{ old('kontak_pengusul') }}" maxlength="30" placeholder="08xxxxxxxxxx">
                                @error('kontak_pengusul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <x-recaptcha saklar="keamanan.recaptcha_usulan_pembangunan" />

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i>Kirim Usulan
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h5 fw-bold mb-3">Usulan Terbaru dari Warga</h2>
                    @forelse ($daftarUsulan as $item)
                        <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom flex-wrap">
                            <div>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis mb-1">{{ $item->kategori }}</span>
                                <div class="fw-semibold small">{{ $item->judul }}</div>
                                <div class="text-muted small">Dusun {{ $item->dusun }} &middot; diajukan {{ $item->inisialPengusul() }}</div>
                            </div>
                            <span class="status-badge status-{{ $item->status }} flex-shrink-0">{{ $item->labelStatus() }}</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada usulan yang diajukan.</p>
                    @endforelse

                    <div class="mt-3">{{ $daftarUsulan->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
