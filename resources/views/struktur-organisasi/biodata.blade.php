@extends('layouts.app')

@section('title', 'Biodata '.$k->nama)

@section('content')
@php
    $f = fn (string $nama, $bawaan = null) => old($nama, $bawaan);
    $tgl = fn ($d) => $d?->format('Y-m-d');
    $dis = $bolehUbah ? '' : 'disabled';
@endphp

<div class="mb-3">
    <a href="{{ route('struktur-organisasi.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke Struktur Organisasi</a>
</div>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Biodata Anggota BPD</h1>
        <p class="mb-0"><span class="fw-semibold">{{ $k->nama }}</span> <span class="text-muted">— {{ $k->jabatan }} · Periode {{ $k->periode?->nama }}</span></p>
    </div>
    <a href="{{ route('buku.anggota') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer me-1"></i>Cetak Buku Anggota</a>
</div>

<div class="alert alert-info small">
    <i class="bi bi-shield-lock me-1"></i>Data ini bersifat pribadi: hanya terlihat oleh pengurus inti, tidak pernah tampil di halaman publik, dan NIK/No. KK disimpan terenkripsi. Setiap pembukaan tercatat di jejak audit.
</div>

@unless ($bolehUbah)
    <div class="alert alert-secondary small">Periode ini sudah diarsipkan, biodata hanya dapat dilihat.</div>
@endunless

<form method="POST" action="{{ route('bagan-struktur.biodata.simpan', $k) }}">
    @csrf @method('PUT')

    <div class="stat-card mb-4">
        <h2 class="h6 fw-bold mb-3">Identitas</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small mb-1" for="nik">NIK</label>
                <input type="text" id="nik" name="nik" class="form-control form-control-sm @error('nik') is-invalid @enderror" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" value="{{ $f('nik', $k->nik) }}" {{ $dis }}>
                @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small mb-1" for="no_kk">No. KK</label>
                <input type="text" id="no_kk" name="no_kk" class="form-control form-control-sm @error('no_kk') is-invalid @enderror" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" value="{{ $f('no_kk', $k->no_kk) }}" {{ $dis }}>
                @error('no_kk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Tempat lahir</label>
                <input type="text" name="tempat_lahir" class="form-control form-control-sm" maxlength="100" value="{{ $f('tempat_lahir', $k->tempat_lahir) }}" {{ $dis }}>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Tanggal lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control form-control-sm @error('tanggal_lahir') is-invalid @enderror" value="{{ $f('tanggal_lahir', $tgl($k->tanggal_lahir)) }}" {{ $dis }}>
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Jenis kelamin</label>
                <select name="jenis_kelamin" class="form-select form-select-sm" {{ $dis }}>
                    <option value="">—</option>
                    <option value="L" @selected($f('jenis_kelamin', $k->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected($f('jenis_kelamin', $k->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Agama</label>
                <select name="agama" class="form-select form-select-sm" {{ $dis }}>
                    <option value="">—</option>
                    @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option @selected($f('agama', $k->agama) === $agama)>{{ $agama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Pendidikan terakhir</label>
                <input type="text" name="pendidikan" class="form-control form-control-sm" maxlength="50" list="daftarPendidikan" value="{{ $f('pendidikan', $k->pendidikan) }}" {{ $dis }}>
                <datalist id="daftarPendidikan">
                    @foreach (['SD', 'SLTP', 'SLTA', 'D3', 'S1', 'S2', 'S3'] as $p)<option value="{{ $p }}">@endforeach
                </datalist>
            </div>
            <div class="col-md-5">
                <label class="form-label small mb-1">Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control form-control-sm" maxlength="100" value="{{ $f('pekerjaan', $k->pekerjaan) }}" {{ $dis }}>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Jumlah anak</label>
                <input type="number" name="jumlah_anak" class="form-control form-control-sm" min="0" max="30" value="{{ $f('jumlah_anak', $k->jumlah_anak) }}" {{ $dis }}>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Tunjangan (Rp)</label>
                <input type="number" name="tunjangan" class="form-control form-control-sm" min="0" value="{{ $f('tunjangan', $k->tunjangan) }}" {{ $dis }}>
            </div>
        </div>
        <p class="form-text mt-2 mb-0">Alamat, kadus/dusun, dan nomor HP diisi pada form kotak di Struktur Organisasi.</p>
    </div>

    <div class="stat-card mb-4">
        <h2 class="h6 fw-bold mb-3">Surat Keputusan</h2>
        <div class="row g-3">
            @foreach ([
                'sk_pengangkatan' => 'SK Pengangkatan / Penetapan',
                'sk_perpanjangan' => 'SK Perpanjangan',
                'sk_pemberhentian' => 'SK Pemberhentian',
            ] as $awalan => $label)
                <div class="col-md-8">
                    <label class="form-label small mb-1">{{ $label }} — nomor</label>
                    <input type="text" name="{{ $awalan }}_nomor" class="form-control form-control-sm" maxlength="100" value="{{ $f($awalan.'_nomor', $k->{$awalan.'_nomor'}) }}" {{ $dis }}>
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1">Tanggal</label>
                    <input type="date" name="{{ $awalan }}_tanggal" class="form-control form-control-sm" value="{{ $f($awalan.'_tanggal', $tgl($k->{$awalan.'_tanggal'})) }}" {{ $dis }}>
                </div>
            @endforeach
            <div class="col-12">
                <label class="form-label small mb-1">Keterangan</label>
                <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255" value="{{ $f('keterangan', $k->keterangan) }}" {{ $dis }}>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="text-danger small mb-3">{{ $errors->first() }}</div>
    @endif

    @if ($bolehUbah)
        <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Biodata</button>
    @endif
</form>
@endsection
