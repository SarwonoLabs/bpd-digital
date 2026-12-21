@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Pengaturan Sistem</h1>
    <p class="text-muted small mb-0">Identitas desa, logo, dan tautan footer — khusus Superadmin.</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-geo-alt me-1"></i>Identitas Desa</h2>
            <p class="text-muted small mb-3">
                Ditampilkan di beranda publik, header, dan footer. Ubah ini saat
                aplikasi dipasang untuk desa lain.
            </p>

            <form method="POST" action="{{ route('pengaturan.identitas') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small">Nama Desa</label>
                    <input type="text" name="nama_desa" class="form-control @error('nama_desa') is-invalid @enderror" value="{{ old('nama_desa', $identitas['nama_desa']) }}" required maxlength="100">
                    @error('nama_desa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror" value="{{ old('kecamatan', $identitas['kecamatan']) }}" required maxlength="100">
                        @error('kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small">Kabupaten</label>
                        <input type="text" name="kabupaten" class="form-control @error('kabupaten') is-invalid @enderror" value="{{ old('kabupaten', $identitas['kabupaten']) }}" required maxlength="100">
                        @error('kabupaten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Alamat Kantor BPD</label>
                    <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $identitas['alamat']) }}" required maxlength="255">
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-sm-7">
                        <label class="form-label small">Email Kontak</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $identitas['email']) }}" required maxlength="150">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label small">Jam Layanan</label>
                        <input type="text" name="jam_layanan" class="form-control @error('jam_layanan') is-invalid @enderror" value="{{ old('jam_layanan', $identitas['jam_layanan']) }}" required maxlength="100">
                        @error('jam_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small">Tagline</label>
                    <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ old('tagline', $identitas['tagline']) }}" required maxlength="150">
                    <div class="form-text">Ditampilkan di beranda publik dan footer.</div>
                    @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Simpan Identitas</button>
            </form>
        </div>

        <div class="stat-card mt-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-file-richtext me-1"></i>Konten Beranda Publik</h2>
            <p class="text-muted small mb-3">
                Judul, deskripsi, dan kutipan pada bagian atas beranda publik — ubah sesuai
                keinginan desa masing-masing.
            </p>

            <form method="POST" action="{{ route('pengaturan.beranda') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small">Judul Hero</label>
                    <textarea name="judul" class="form-control @error('judul') is-invalid @enderror" rows="2" required maxlength="150">{{ old('judul', $beranda['judul']) }}</textarea>
                    <div class="form-text">Baris baru akan tampil sebagai baris baru.</div>
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3" required maxlength="500">{{ old('deskripsi', $beranda['deskripsi']) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small">Kutipan</label>
                    <textarea name="kutipan" class="form-control @error('kutipan') is-invalid @enderror" rows="2" required maxlength="300">{{ old('kutipan', $beranda['kutipan']) }}</textarea>
                    <div class="form-text">Ditampilkan dalam kartu kutipan di sisi kanan beranda.</div>
                    @error('kutipan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Simpan Konten Beranda</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-image me-1"></i>Tampilan — Logo &amp; Favicon</h2>
            <p class="text-muted small mb-3">
                PNG dengan latar transparan disarankan — gambar akan disimpan ulang sebagai PNG.
                Kosongkan berkas yang tidak ingin diganti.
            </p>

            <form method="POST" action="{{ route('pengaturan.tampilan') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @foreach ([
                    'logo_bpd' => ['Logo BPD', 'assets/images/logo-bpd.png'],
                    'logo_purbalingga' => ['Logo Kabupaten/Pemda', 'assets/images/logo-purbalingga.png'],
                    'favicon' => ['Favicon', 'assets/images/logo-bpd.png'],
                ] as $kunci => [$label, $bawaan])
                    <div class="mb-3">
                        <label class="form-label small">{{ $label }}</label>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ gambar_pengaturan('identitas.'.$kunci, $bawaan) }}" alt="{{ $label }} saat ini" style="height:2.5rem;width:auto;" class="border rounded-2 p-1 bg-white">
                            <input type="file" name="{{ $kunci }}" class="form-control form-control-sm @error($kunci) is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                        </div>
                        @error($kunci)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary btn-sm mt-2">Simpan Tampilan</button>
            </form>
        </div>

        <div class="stat-card mt-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-patch-check me-1"></i>Stempel Digital</h2>
            <p class="text-muted small mb-3">
                Dipakai pada kolom pengesahan di lembar cetak (buku administrasi, data pengurus, laporan kegiatan).
                Unggah PNG berlatar transparan agar tanda tangan di bawahnya tetap terlihat. Berkas disimpan tertutup
                dan hanya tampil bagi pengguna yang sudah masuk. Pada lembar cetak, stempel bisa dimatikan lewat kotak centang.
            </p>

            @php($adaStempel = \App\Support\Penandatangan::adaStempel())
            <form method="POST" action="{{ route('pengaturan.stempel') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small" for="stempel">Berkas stempel</label>
                    <div class="d-flex align-items-center gap-3">
                        @if ($adaStempel)
                            <img src="{{ route('stempel.gambar') }}?v={{ md5((string) setting(\App\Support\Penandatangan::KUNCI_STEMPEL)) }}" alt="Stempel saat ini" style="height:4rem;width:auto;" class="border rounded-2 p-1 bg-white">
                        @endif
                        <input type="file" id="stempel" name="stempel" class="form-control form-control-sm @error('stempel') is-invalid @enderror" accept="image/png,image/jpeg,image/webp">
                    </div>
                    @error('stempel')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small" for="ukuran">Ukuran pada cetakan (piksel)</label>
                    <input type="number" id="ukuran" name="ukuran" class="form-control form-control-sm @error('ukuran') is-invalid @enderror" min="60" max="220" value="{{ old('ukuran', \App\Support\Penandatangan::ukuran()) }}" style="max-width:8rem">
                    @error('ukuran')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="bawaan" id="bawaan" value="1" @checked(old('bawaan', \App\Support\Penandatangan::bawaan()))>
                    <label class="form-check-label small" for="bawaan">Bubuhkan stempel secara bawaan saat mencetak</label>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Simpan Stempel</button>
            </form>

            @if ($adaStempel)
                <form method="POST" action="{{ route('pengaturan.stempel.hapus') }}" class="mt-2" data-konfirmasi="Hapus stempel digital?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus Stempel</button>
                </form>
            @endif
        </div>

        <div class="stat-card mt-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-link-45deg me-1"></i>Tautan Footer</h2>
            <p class="text-muted small mb-3">
                Tautan eksternal (situs desa, situs Pemda, dll.) yang ditampilkan di footer halaman publik.
            </p>

            @forelse ($tautanFooter as $tautan)
                <div class="py-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="text-break">
                            <div class="small fw-semibold">{{ $tautan->label }}</div>
                            <div class="small text-muted">{{ $tautan->url }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button" class="btn btn-sm btn-link p-0" data-bs-toggle="collapse" data-bs-target="#editTautan{{ $tautan->id }}" aria-label="Ubah tautan">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form method="POST" action="{{ route('tautan-footer.destroy', $tautan) }}" data-konfirmasi="Hapus tautan ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="collapse" id="editTautan{{ $tautan->id }}">
                        <form method="POST" action="{{ route('tautan-footer.update', $tautan) }}" class="row g-2 mt-2">
                            @csrf @method('PUT')
                            <div class="col-sm-4">
                                <input type="text" name="label" value="{{ $tautan->label }}" class="form-control form-control-sm" required maxlength="100">
                            </div>
                            <div class="col-sm-5">
                                <input type="url" name="url" value="{{ $tautan->url }}" class="form-control form-control-sm" required maxlength="255">
                            </div>
                            <div class="col-sm-2">
                                <input type="number" name="urutan" value="{{ $tautan->urutan }}" class="form-control form-control-sm" min="0" placeholder="Urutan">
                            </div>
                            <div class="col-sm-1">
                                <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-check-lg"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada tautan footer.</p>
            @endforelse

            <form method="POST" action="{{ route('tautan-footer.store') }}" class="row g-2 mt-3">
                @csrf
                <div class="col-sm-4">
                    <input type="text" name="label" class="form-control form-control-sm" placeholder="Label" required maxlength="100">
                </div>
                <div class="col-sm-5">
                    <input type="url" name="url" class="form-control form-control-sm" placeholder="https://..." required maxlength="255">
                </div>
                <div class="col-sm-2">
                    <input type="number" name="urutan" class="form-control form-control-sm" placeholder="Urutan" min="0">
                </div>
                <div class="col-sm-1">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-plus-lg"></i></button>
                </div>
            </form>
            @error('label')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            @error('url')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
@endsection
