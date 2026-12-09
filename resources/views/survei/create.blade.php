@extends('layouts.app')

@section('title', 'Buat Survei')

@section('content')
<div class="mb-3">
    <a href="{{ route('survei.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="stat-card">
            <h1 class="h5 fw-bold mb-3">Buat Survei Baru</h1>

            <form method="POST" action="{{ route('survei.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label small">Judul Survei</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" maxlength="150" required>
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Jenis Survei</label>
                    <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                        <option value="">Pilih jenis</option>
                        @foreach ($jenisList as $value => $label)
                            <option value="{{ $value }}" @selected(old('jenis') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small">Deskripsi <span class="text-muted">(opsional)</span></label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3" maxlength="2000">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small">Tanggal Mulai <span class="text-muted">(opsional)</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}">
                        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small">Tanggal Selesai <span class="text-muted">(opsional)</span></label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai') }}">
                        @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control @error('pertanyaan') is-invalid @enderror" rows="6" maxlength="5000" required placeholder="Satu pertanyaan per baris. Akhiri dengan [rating] untuk pertanyaan skala 1-5, misalnya:&#10;Seberapa puas Anda dengan tindak lanjut aspirasi? [rating]&#10;Apa usulan Anda untuk perbaikan pelayanan desa?">{{ old('pertanyaan') }}</textarea>
                    <div class="form-text">Satu baris = satu pertanyaan. Tambahkan <code>[rating]</code> di akhir baris untuk pertanyaan skala 1–5; selain itu dianggap pertanyaan teks bebas.</div>
                    @error('pertanyaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Buat Survei</button>
            </form>
        </div>
    </div>
</div>
@endsection
