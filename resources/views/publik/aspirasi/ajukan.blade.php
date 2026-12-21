@extends('layouts.publik')

@section('title', 'Ajukan Aspirasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            @if (session('tiket'))
                <div class="ticket-result p-4 p-md-5 mb-4 text-center">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width:3.5rem;height:3.5rem;">
                        <i class="bi bi-check-lg fs-3"></i>
                    </span>
                    <h2 class="h5 fw-bold mb-2">Aspirasi Anda berhasil diajukan</h2>
                    <p class="text-muted small mb-4">
                        Simpan nomor tiket dan kode akses berikut untuk mengecek status. Kode akses
                        hanya ditampilkan satu kali dan tidak dapat dilihat kembali.
                    </p>
                    <div class="row g-3 justify-content-center">
                        <div class="col-sm-6">
                            <div class="border rounded-3 p-3">
                                <div class="text-muted small text-uppercase mb-1">Nomor Tiket</div>
                                <div class="fs-5 fw-bold text-primary">{{ session('tiket.nomor_tiket') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded-3 p-3">
                                <div class="text-muted small text-uppercase mb-1">Kode Akses</div>
                                <div class="fs-5 fw-bold text-primary">{{ session('tiket.token') }}</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('publik.aspirasi.cek-status') }}" class="btn btn-primary mt-4">
                        <i class="bi bi-search me-1"></i>Cek Status Sekarang
                    </a>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Ajukan Aspirasi & Pengaduan</h1>
                    <p class="text-muted small mb-4">
                        Sampaikan aspirasi, usulan pembangunan, keluhan pelayanan, atau masalah
                        lingkungan kepada BPD. Tidak perlu akun — cukup simpan nomor tiket Anda.
                    </p>

                    <form method="POST" action="{{ route('publik.aspirasi.simpan') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($kategoriList as $kategori)
                                    <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Singkat</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" maxlength="150" required placeholder="Contoh: Jalan rusak di Dusun Krajan">
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" maxlength="255" required placeholder="Dusun / RT-RW / titik lokasi">
                            @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" maxlength="3000" required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Pendukung <span class="text-muted">(opsional)</span></label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WEBP. Maksimal 3 MB.</div>
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4">

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_anonim" name="is_anonim" value="1" @checked(old('is_anonim'))>
                            <label class="form-check-label" for="is_anonim">Rahasiakan identitas saya dari petugas yang menangani</label>
                        </div>

                        <div class="mb-3" id="kolomNama">
                            <label for="nama_pelapor" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama_pelapor') is-invalid @enderror" id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor') }}" maxlength="150">
                            @error('nama_pelapor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="kontak_pelapor" class="form-label">Nomor HP</label>
                            <input type="text" class="form-control @error('kontak_pelapor') is-invalid @enderror" id="kontak_pelapor" name="kontak_pelapor" value="{{ old('kontak_pelapor') }}" maxlength="30" required placeholder="08xxxxxxxxxx">
                            <div class="form-text">Tetap diperlukan untuk tindak lanjut, meski identitas Anda dirahasiakan dari petugas.</div>
                            @error('kontak_pelapor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <x-recaptcha saklar="keamanan.recaptcha_aspirasi" />

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i>Kirim Aspirasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script nonce="{{ csp_nonce() }}">
    document.getElementById('is_anonim')?.addEventListener('change', function () {
        document.getElementById('kolomNama').style.display = this.checked ? 'none' : '';
    });
</script>
@endsection
