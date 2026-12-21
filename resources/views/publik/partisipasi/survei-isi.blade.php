@extends('layouts.publik')

@section('title', $survei->judul)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="mb-3">
                <a href="{{ route('publik.partisipasi.survei') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar survei</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $survei->labelJenis() }}</span>
                    <h1 class="h4 fw-bold mb-1">{{ $survei->judul }}</h1>
                    @if ($survei->deskripsi)
                        <p class="text-muted small mb-4">{{ $survei->deskripsi }}</p>
                    @endif

                    <form method="POST" action="{{ route('publik.partisipasi.survei.simpan', $survei) }}" novalidate>
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <label class="form-label small">Nama <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" maxlength="150">
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small">Dusun <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('dusun') is-invalid @enderror" name="dusun" value="{{ old('dusun') }}" maxlength="100">
                                @error('dusun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small">Kontak <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('kontak') is-invalid @enderror" name="kontak" value="{{ old('kontak') }}" maxlength="30">
                                @error('kontak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        @foreach ($survei->pertanyaan as $pertanyaan)
                            <div class="mb-4">
                                <label class="form-label">
                                    {{ $pertanyaan->pertanyaan }}
                                    @if ($pertanyaan->wajib)<span class="text-danger">*</span>@endif
                                </label>

                                @if ($pertanyaan->tipe === 'rating')
                                    <div class="d-flex gap-3">
                                        @for ($nilai = 1; $nilai <= 5; $nilai++)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jawaban[{{ $pertanyaan->id }}]" id="p{{ $pertanyaan->id }}_{{ $nilai }}" value="{{ $nilai }}" @checked(old("jawaban.{$pertanyaan->id}") == $nilai)>
                                                <label class="form-check-label small" for="p{{ $pertanyaan->id }}_{{ $nilai }}">{{ $nilai }}</label>
                                            </div>
                                        @endfor
                                    </div>
                                @else
                                    <textarea class="form-control @error("jawaban.{$pertanyaan->id}") is-invalid @enderror" name="jawaban[{{ $pertanyaan->id }}]" rows="2" maxlength="2000">{{ old("jawaban.{$pertanyaan->id}") }}</textarea>
                                @endif
                                @error("jawaban.{$pertanyaan->id}")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        @endforeach

                        <x-recaptcha saklar="keamanan.recaptcha_survei" />

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i>Kirim Jawaban
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
