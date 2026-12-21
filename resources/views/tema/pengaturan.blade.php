@extends('layouts.app')

@section('title', 'Pengaturan Tema — '.$tema['nama'])

@section('content')
<div class="mb-4">
    <a href="{{ route('tema.index') }}" class="small text-muted d-block mb-2"><i class="bi bi-arrow-left me-1"></i>Kembali ke Tema Tampilan</a>
    <h1 class="h4 fw-bold mb-1">Pengaturan Tema "{{ $tema['nama'] }}"</h1>
    <p class="text-muted small mb-0">{{ $tema['deskripsi'] }}</p>
</div>

@if ($kelompok->isEmpty())
    <div class="stat-card">
        <p class="text-muted small mb-0">Tema ini belum punya pengaturan tambahan.</p>
    </div>
@else
    <form method="POST" action="{{ route('tema.pengaturan.simpan', $tema['slug']) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @foreach ($kelompok as $namaKelompok => $opsiKelompok)
            <div class="stat-card mb-4">
                <h2 class="h6 fw-bold mb-3">{{ $namaKelompok }}</h2>

                @foreach ($opsiKelompok as $opsi)
                    @php($kunci = $opsi['key'])
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ $opsi['label'] ?? $kunci }}</label>

                        @switch($opsi['type'] ?? null)
                            @case('textarea')
                                <textarea name="opsi[{{ $kunci }}]" rows="3" class="form-control @error('opsi.'.$kunci) is-invalid @enderror">{{ old('opsi.'.$kunci, $nilai[$kunci] ?? '') }}</textarea>
                                @break

                            @case('warna')
                                <input type="color" name="opsi[{{ $kunci }}]" class="form-control form-control-color @error('opsi.'.$kunci) is-invalid @enderror" value="{{ old('opsi.'.$kunci, $nilai[$kunci] ?? '#000000') }}">
                                @break

                            @case('gambar')
                                <p class="text-muted small mb-2">
                                    @if ($nilai[$kunci] ?? null)
                                        <img src="{{ asset('storage/'.$nilai[$kunci]) }}" alt="{{ $opsi['label'] ?? $kunci }}" style="height:2.5rem;width:auto;" class="border rounded-2 p-1 bg-white me-2">
                                    @else
                                        Memakai bawaan tema.
                                    @endif
                                </p>
                                <input type="file" name="opsi[{{ $kunci }}]" class="form-control form-control-sm @error('opsi.'.$kunci) is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                                @break

                            @default
                                <input type="text" name="opsi[{{ $kunci }}]" class="form-control @error('opsi.'.$kunci) is-invalid @enderror" value="{{ old('opsi.'.$kunci, $nilai[$kunci] ?? '') }}">
                        @endswitch

                        @if ($opsi['keterangan'] ?? null)
                            <div class="form-text">{{ $opsi['keterangan'] }}</div>
                        @endif
                        @error('opsi.'.$kunci)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary btn-sm">Simpan Pengaturan Tema</button>
    </form>
@endif
@endsection
