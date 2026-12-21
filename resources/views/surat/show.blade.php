@extends('layouts.app')

@section('title', $surat->perihal)

@section('content')
<div class="mb-3">
    <a href="{{ route('surat.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke arsip surat</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
                <div>
                    <span class="badge {{ $surat->arah === 'masuk' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary-emphasis' }} mb-2">{{ $surat->labelArah() }}</span>
                    <h1 class="h5 fw-bold mb-0">{{ $surat->perihal }}</h1>
                </div>
                <div class="d-flex gap-2">
                    @if ($surat->arah === 'masuk')
                        <a href="{{ route('surat.disposisi', $surat) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-printer me-1"></i>Lembar Disposisi
                        </a>
                    @endif
                    @if ($bolehKelola)
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#ubahSurat"><i class="bi bi-pencil me-1"></i>Ubah</button>
                        <form method="POST" action="{{ route('surat.destroy', $surat) }}" data-konfirmasi="Hapus surat ini beserta semua berkasnya? Tidak dapat dikembalikan.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>

            <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted fw-normal">Nomor surat</dt><dd class="col-sm-8">{{ $surat->nomor_surat }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Tanggal surat</dt><dd class="col-sm-8">{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">{{ $surat->arah === 'masuk' ? 'Diterima' : 'Dikirim' }}</dt><dd class="col-sm-8">{{ $surat->tanggalAgenda()->translatedFormat('d F Y') }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">{{ $surat->arah === 'masuk' ? 'Dari' : 'Kepada' }}</dt><dd class="col-sm-8">{{ $surat->asal_tujuan }}</dd>
                @if ($surat->alamat_tujuan)
                    <dt class="col-sm-4 text-muted fw-normal">Alamat</dt><dd class="col-sm-8">{{ $surat->alamat_tujuan }}</dd>
                @endif
                @if ($surat->isi_ringkas)
                    <dt class="col-sm-4 text-muted fw-normal">Isi singkat</dt><dd class="col-sm-8" style="white-space: pre-line">{{ $surat->isi_ringkas }}</dd>
                @endif
                @if ($surat->disposisi)
                    <dt class="col-sm-4 text-muted fw-normal">Disposisi</dt><dd class="col-sm-8">{{ $surat->disposisi }}</dd>
                @endif
                @if ($surat->keterangan)
                    <dt class="col-sm-4 text-muted fw-normal">Keterangan</dt><dd class="col-sm-8">{{ $surat->keterangan }}</dd>
                @endif
                @if ($surat->rapat)
                    <dt class="col-sm-4 text-muted fw-normal">Terkait kegiatan</dt>
                    <dd class="col-sm-8"><a href="{{ route('rapat.show', $surat->rapat) }}">{{ $surat->rapat->judul }}</a></dd>
                @endif
                <dt class="col-sm-4 text-muted fw-normal">Dicatat oleh</dt><dd class="col-sm-8 mb-0">{{ $surat->dicatatOleh->name ?? '—' }}</dd>
            </dl>
        </div>

        @if ($bolehKelola)
            <div class="collapse {{ $errors->any() && ! $errors->has('berkas') ? 'show' : '' }} mb-4" id="ubahSurat">
                <div class="stat-card">
                    <h2 class="h6 fw-bold mb-3">Ubah Data Surat</h2>
                    <form method="POST" action="{{ route('surat.update', $surat) }}" class="row g-2">
                        @csrf @method('PUT')
                        @include('surat._form', ['surat' => $surat])
                        @if ($errors->any() && ! $errors->has('berkas'))
                            <div class="col-12 text-danger small">{{ $errors->first() }}</div>
                        @endif
                        <div class="col-12"><button class="btn btn-sm btn-primary">Simpan Perubahan</button></div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-paperclip me-1"></i>Berkas Surat</h2>

            @if ($surat->berkas_path)
                <a href="{{ route('surat.berkas', $surat) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-body">
                    <span class="small"><i class="bi bi-file-earmark-text me-1"></i>Berkas utama</span>
                    <span class="small text-muted"><i class="bi bi-download"></i></span>
                </a>
            @endif

            @foreach ($surat->lampiran as $lampiran)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <a href="{{ route('surat.lampiran.berkas', [$surat, $lampiran]) }}" class="small text-decoration-none text-body flex-grow-1">
                        <i class="bi bi-file-earmark me-1"></i>{{ $lampiran->nama }}
                    </a>
                    @if ($bolehKelola)
                        <form method="POST" action="{{ route('surat.lampiran.hapus', [$surat, $lampiran]) }}" data-konfirmasi="Hapus berkas ini?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-link text-danger p-0" aria-label="Hapus berkas"><i class="bi bi-x-lg"></i></button>
                        </form>
                    @endif
                </div>
            @endforeach

            @if ($surat->jumlahBerkas() === 0)
                <p class="text-muted small mb-0">Belum ada berkas yang dilampirkan.</p>
            @endif

            @if ($bolehKelola)
                <form method="POST" action="{{ route('surat.lampiran.tambah', $surat) }}" enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <label class="form-label small mb-1">Tambah berkas / halaman</label>
                    <input type="file" name="berkas[]" class="form-control form-control-sm mb-2" multiple required accept="image/jpeg,image/png,image/webp,application/pdf">
                    @error('berkas')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <button class="btn btn-sm btn-outline-primary w-100">Unggah</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
