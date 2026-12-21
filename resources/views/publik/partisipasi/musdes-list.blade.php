@extends('layouts.publik')

@section('title', 'Daftar Musyawarah Desa')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <h1 class="h4 fw-bold mb-1">Musyawarah Desa Mendatang</h1>
            <p class="text-muted small mb-4">Daftarkan diri Anda sebagai peserta Musyawarah Desa (Musdes).</p>

            @forelse ($daftarMusdes as $rapat)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
                            <div>
                                <h2 class="h6 fw-bold mb-1">{{ $rapat->judul }}</h2>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $rapat->tanggal->translatedFormat('d F Y') }}
                                    &middot; <i class="bi bi-clock me-1"></i>{{ \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H:i') }} WIB
                                </div>
                                <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $rapat->lokasi }}</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('publik.partisipasi.musdes.daftar', $rapat) }}" class="row g-2" novalidate>
                            @csrf
                            <div class="col-sm-4">
                                <input type="text" class="form-control form-control-sm" name="nama_eksternal" placeholder="Nama Lengkap" maxlength="150" required>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control form-control-sm" name="instansi_eksternal" placeholder="Dusun / RT-RW (opsional)" maxlength="150">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control form-control-sm" name="kontak_eksternal" placeholder="Nomor HP" maxlength="30" required>
                            </div>
                            <div class="col-sm-2">
                                <button type="submit" class="btn btn-sm btn-primary w-100">Daftar</button>
                            </div>
                            <div class="col-12 mt-2">
                                <x-recaptcha saklar="keamanan.recaptcha_musdes_daftar" />
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center text-muted">
                        Belum ada Musyawarah Desa yang dijadwalkan dalam waktu dekat.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
